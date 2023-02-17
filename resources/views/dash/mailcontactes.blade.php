<html>
    <header>

    </header>
    <body>
    <h2>Formulario de Contacto</h2> <br><br>

        Tienes un correo electrónico de: {{ $data['name'] }}   <br><br>

        Detalles del Cliente: <br><br>

        Nombre:  {{ $data['name'] }} <br>
        Email:  {{ $data['email'] }} <br>
        Mensaje:  {{ $data['message'] }} <br><br>

        Gracias,
        RSM Uruguay, Web Site Group.
    </body>
</html>
