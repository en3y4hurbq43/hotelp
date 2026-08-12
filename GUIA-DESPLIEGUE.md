# Guía de despliegue — Hotel Las Palmas (Render + Vercel)

Sigue las 4 etapas EN ORDEN. No te saltes pasos.

===================================================================
ETAPA 1 — Actualizar tu proyecto y subirlo a GitHub
===================================================================
Copia estos archivos (ya vienen listos) a tu proyecto, en la misma ruta:

  backend/Dockerfile                                    (NUEVO)
  backend/database/migrations/2026_01_01_000001_add_rol_to_users_table.php
  backend/database/migrations/2026_01_01_000003_create_habitaciones_table.php
  backend/database/migrations/2026_01_01_000004_create_reservaciones_table.php
  backend/database/migrations/2026_02_01_000001_add_cliente_role_and_link.php
  backend/database/seeders/DatabaseSeeder.php
  frontend/vercel.json                                  (NUEVO)

Estos cambios hacen que el proyecto funcione con PostgreSQL (Render no da MySQL).
Se convirtieron las columnas ENUM a texto y se quitó un comando exclusivo de MySQL.

Luego sube todo a GitHub:
    cd D:\hotelp
    git add .
    git commit -m "Prepara el proyecto para despliegue en Render y Vercel"
    git push

===================================================================
ETAPA 2 — Crear la base de datos PostgreSQL en Render
===================================================================
1. Entra a https://render.com y crea una cuenta (puedes usar tu GitHub).
2. Botón "New +" -> "Postgres".
3. Ponle un nombre: hotel-db. Region: la más cercana. Plan: Free.
4. Clic en "Create Database". Espera 1-2 minutos.
5. Cuando esté lista, entra a la base y busca la sección "Connections".
   Anota estos datos (los usarás en la Etapa 3):
     - Hostname (Internal Database URL o los campos sueltos: host, port, db, user, password)
   Tip: usa el "Internal Database URL" si el backend está en el mismo Render.

===================================================================
ETAPA 3 — Desplegar el BACKEND (Laravel) en Render
===================================================================
1. En Render: "New +" -> "Web Service".
2. Conecta tu repositorio de GitHub (hotel-las-palmas).
3. Configura:
     - Name: hotel-backend
     - Root Directory:  backend        <-- MUY IMPORTANTE
     - Environment: Docker
     - Plan: Free
4. En "Environment Variables" agrega estas (una por una):

     APP_NAME           Hotel Las Palmas
     APP_ENV            production
     APP_KEY            (pega la del archivo APP_KEY.txt)
     APP_DEBUG          false
     APP_URL            https://hotel-backend.onrender.com   (ajusta al nombre real)

     DB_CONNECTION      pgsql
     DB_HOST            (host de tu base de la Etapa 2)
     DB_PORT            5432
     DB_DATABASE        (nombre de la base)
     DB_USERNAME        (usuario)
     DB_PASSWORD        (contraseña)

     FRONTEND_URL       https://hotel-frontend.vercel.app    (lo ajustas en la Etapa 4)

     # Correo (recuperación de contraseña). Usa tus datos de Gmail/Mailtrap:
     MAIL_MAILER        smtp
     MAIL_HOST          smtp.gmail.com
     MAIL_PORT          587
     MAIL_USERNAME      (tu correo)
     MAIL_PASSWORD      (tu contraseña de aplicación)
     MAIL_ENCRYPTION    tls
     MAIL_FROM_ADDRESS  (tu correo)

5. Clic en "Create Web Service". Render construirá con el Dockerfile
   (tarda varios minutos). Al terminar, te da una URL tipo:
     https://hotel-backend.onrender.com
6. Prueba en el navegador:  https://hotel-backend.onrender.com/api/sitio/habitaciones
   Debe responder un JSON con las habitaciones. Si lo hace, el backend y la
   base ya funcionan (las migraciones y el seeder corren solos al arrancar).

===================================================================
ETAPA 4 — Desplegar el FRONTEND (Vue) en Vercel
===================================================================
1. Entra a https://vercel.com y crea cuenta con tu GitHub.
2. "Add New..." -> "Project" -> importa tu repositorio.
3. Configura:
     - Root Directory:  frontend        <-- MUY IMPORTANTE
     - Framework Preset: Vite (lo detecta solo)
4. En "Environment Variables" agrega:
     VITE_API_URL          https://hotel-backend.onrender.com/api
     VITE_PAYPAL_CLIENT_ID (tu Client ID de PayPal sandbox)
5. Clic en "Deploy". Al terminar te da una URL tipo:
     https://hotel-frontend.vercel.app
6. COPIA esa URL y vuelve a Render -> hotel-backend -> Environment ->
   corrige FRONTEND_URL con esa URL exacta -> guarda (el backend se reinicia).
   Esto es necesario para que el navegador permita la conexión (CORS).

===================================================================
LISTO
===================================================================
Tu sistema queda público en la URL de Vercel. Esa es la "URL funcional"
que pide el Paso 14. Pruébala: abre el sitio, inicia sesión como
gerente@laspalmas.com / gerente123, y navega el panel.

--- NOTAS IMPORTANTES (léelas) ---
* Plan Free de Render: el backend "se duerme" tras 15 min sin uso. La primera
  visita después de dormir tarda ~30-50 segundos en despertar. Es normal.
  Para la exposición, abre el sitio 1 minuto antes para que ya esté despierto.
* Cada vez que hagas cambios, súbelos con git push y Render/Vercel se
  actualizan solos.
* Si el backend marca error, entra a Render -> Logs para ver el mensaje.
* El seeder usa firstOrCreate, así que no duplica datos aunque se reinicie.
