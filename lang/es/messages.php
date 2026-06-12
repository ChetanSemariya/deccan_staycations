<?php

return [
    'welcome' => 'Bienvenido',
    'email' => 'Correo electrónico',
    'setting' => 'Configuración',
    'submit' => 'Enviar',
    'update' => 'Actualizar',
    'enter name' => 'Ingrese el nombre',
    'enter email' => 'Ingrese el correo electrónico',
    'view profile' => 'Ver perfil',
    'app_charge' => 'Cargo de la aplicación',
    'enter_app_charge' => 'Ingrese el cargo de la aplicación',
    'in_percentage' => 'En porcentaje',
    
    // change password
    'change password' => 'Cambiar contraseña',
    'old password' => 'Contraseña anterior',
    'new password' => 'Nueva contraseña',
    'confirm password' => 'Confirmar contraseña',
    'update password' => 'Actualizar contraseña',
    'Enter old password' => 'Ingrese la contraseña anterior',
    'Enter new password' => 'Ingrese la nueva contraseña',
    'Enter confirm password' => 'Ingrese la confirmación de la contraseña',
    
    // pages
    'title' => 'Título',
    'description' => 'Descripción',
    'Enter title' => 'Ingrese el título',
    'Enter Description' => 'Ingrese la descripción',
    
    // dashboard
    'dashboard' => 'Panel de control',
    'home' => 'Hogar',
    'doctors' => 'Doctores',
    'clients' => 'Clientes',
    'categories' => 'Categorías',
    'services' => 'Servicios',
    
    // categories
    'add categories' => 'Agregar categorías',
    'image' => 'Imagen',
    'icon' => 'Ícono',
    'name' => 'Nombre',
    'price' => 'Precio',
    'action' => 'Acción',
    'enter category' => 'Introduzca la categoría',
    
    // services 
    'add services' => 'Agregar servicios',
    'enter service' => 'Ingrese el servicio',
    'enter price' => 'Ingrese el precio',
    
    // messages
    'Profile Updated Successfully!' => 'Perfil actualizado correctamente!',
    'Invalid Credentials!' => '¡Credenciales no válidas!',
    'logout_confirm' => '¿Estás seguro de que quieres cerrar sesión?',
    
    // template
    'hi' => 'Hola',
    'your_otp' => 'Tu OTP',
    'password_reset_request' => 'Hemos recibido una solicitud para restablecer tu contraseña de Rie. Por favor, utiliza la contraseña de un solo uso (OTP) a continuación para establecer una nueva contraseña de forma segura:',
    "reset_password_otp" => "Este código será válido durante los próximos 30 minutos. Si no solicitaste un restablecimiento de contraseña, ignora este correo electrónico o contacta con nuestro equipo de soporte.",
    'best_regards' => 'Saludos cordiales',
    'the_rie_team' => 'El equipo de Rie',
    'copyrights' => 'Derechos de autor',

    // custom vaidation messages
    'validation' => [
        'new_password_different' => 'Tu nueva contraseña debe ser diferente de la que usaste anteriormente.',
        'password_updated' => '¡Contraseña actualizada con éxito!',
        'password_mismatch' => '¡La nueva contraseña y la confirmación no coinciden!',
        'incorrect_old_password' => '¡La contraseña anterior es incorrecta!',
        
        // api messages
        'Header_authorization' => 'Se requiere autorización de encabezado',
        'Incorrect_authorization' => 'El token de autorización es incorrecto',
        'validation_error' => 'Error de validación',
        'registered_successfully!' => '¡Registrado con éxito!',
        'error_occurred:' => 'Ocurrió un error:',
        'updated_successfully' => '¡Actualizado con éxito!',
        'Registration_Successful' => 'Registro exitoso',
        'Bio_incomplete' => 'Biografía incompleta',
        'Mandatory_Document_incomplete' => 'El documento obligatorio está incompleto',
        'Bank_Details_incomplete' => 'Los detalles bancarios están incompletos',
        'Services_incomplete' => 'Los servicios están incompletos',
        'Working_Days_incomplete' => 'Los días laborables están incompletos',
        'Schedule_Incomplete' => 'Horario incompleto',
        'Registration_incomplete_please_complete_all_steps_before_login' => 'Registro incompleto. Por favor, complete todos los pasos antes de iniciar sesión.',
        'Your_account_not_verified_wait_for_administrator_approval' => 'Su cuenta no está verificada, por favor espere la aprobación del administrador!',
        
        // 
        'Login_successful!' => '¡Inicio de sesión exitoso!',
        'Logout_successfully!' => '¡Cierre de sesión exitoso!',
        'Invalid_Credentials_or_user_not_found!' => 'Credenciales inválidas o usuario no encontrado',
        'User_detail_retrieve_successfully!' => '¡Detalles del usuario recuperados con éxito!',
        'Account_deleted_successfully!' => '¡Cuenta eliminada con éxito!',
        'Document_not_found!' => '¡Documento no encontrado!',
        'Document_deleted_successfully!' => '¡Documento eliminado con éxito!',
        'Otp_send_successfully' => '¡OTP enviado con éxito a su correo registrado!',
        'Failed_to_send_OTP_email' => 'Error al enviar el correo de OTP.',
        'Incorrect_OTP_or_otp_not_found' => 'OTP incorrecto o no encontrado',
        'OTP_expired_msg' => 'El OTP ha expirado. ¡Solicite uno nuevo!',
        'OTP_verified_successfully!' => '¡OTP verificado con éxito!',
        'Password_reset_successfully!' => '¡Contraseña restablecida con éxito!',
        'userId_required' => 'El ID de usuario es obligatorio.',
        'provided_user_ID_doesnot_exist.' => 'El ID de usuario proporcionado no existe.',
        'account_verified_by_admin' => 'Su cuenta ha sido verificada con éxito por el administrador.',

        // 
        'Data_not_found!' => '¡Datos no encontrados!',
        'privacy_policy_retrieve_successfully!' => '¡Política de privacidad recuperada con éxito!',
        'terms_conditions_retrieve_successfully!' => '¡Términos y condiciones recuperados con éxito!',

        // 
        'category_list_not_found!' => '¡Lista de categorías no encontrada!',
        'category_list_retrieve_successfully!' => '¡Lista de categorías recuperada con éxito!',
        
        //
        'service_list_not_found!' => '¡Lista de servicios no encontrada!',
        'service_list_retrieve_successfully' => '¡Lista de servicios recuperada con éxito!',

        // 
        'Latitude_Longitude_required' => 'Se requieren latitud y longitud',
        'doctors_not_found' => '¡Doctores no encontrados!',
        'data_retrieve_successfully' => '¡Datos recuperados con éxito!',
        'apppointment_details_not_found' => '¡Detalles de la cita no encontrados!',
        'apppointment_details_retrieve_successfully' => '¡Detalles de la cita recuperados con éxito!',
        'appointment_accepted_successfully' => '¡Cita aceptada con éxito!',
        'appointment_rejected_successfully' => '¡Cita rechazada con éxito!',

        // my earnings
        'earnings_retrieved_successfully' => '¡Ganancias recuperadas con éxito!',

        
        // reviews
        'reviews_not_found' => '¡Opiniones no encontradas!',
        'reviews_fetch_successfully' => '¡Opiniones recuperadas con éxito!',
        'review_submitted_successfully' => '¡Opinión enviada con éxito!',
        
        // doc profile
        'profile_not_found' => '¡Perfil no encontrado!',
        'profile_retrieve_successfully' => '¡Perfil recuperado con éxito!',
        
        // reserved booking
        'reservation_completed_successfully' => '¡Reserva completada con éxito!',
        'reservation_listing_retrieve_successfully' => '¡Lista de reservas recuperada con éxito!',
        'reserved_booking_not_found' => '¡Reserva reservada no encontrada!',
        'reservation_detail_retrieve_successfully' => '¡Detalles de la reserva recuperados con éxito!',
        'appointment_booked_successfully' => '¡Cita reservada con éxito!',
        
        // reschedule booking
        'schedule_not_found' => '¡Horario no encontrado!',
        'schedule_cancelled_successfully' => '¡Horario cancelado con éxito!',
        'schedule_details_retrieve_successfully' => '¡Detalles del horario recuperados con éxito!',
        'schedule_list_retrieved_successfully' => '¡Lista de horarios recuperada con éxito!',

        // favourites
        'add_to_favourites_successfully' => '¡Añadido a favoritos con éxito!',
        'removed_from_favourites_successfully' => '¡Eliminado de favoritos con éxito!',
        'favourites_list_not_found' => '¡Lista de favoritos no encontrada!',
        'favourites_listing_retrieve_successfully' => '¡Lista de favoritos recuperada con éxito!',
        
        // notification
        'notification_not_found' => 'Notificación no encontrada!',
        'notification_retrieve_successfully' => 'Notificación recuperada con éxito!',
        'appointment_accepted' => '¡Tu cita ha sido aceptada!',
        'appointment_declined' => '¡Tu cita ha sido rechazada!'

    ]
    
];