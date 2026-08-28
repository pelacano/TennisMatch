<?php
namespace App\Controllers;

use App\Core\Controller;

class SupportController extends Controller {

    public function chat() {
        $this->requireAuth();
        
        $input = json_decode(file_get_contents('php://input'), true);
        $message = $input['message'] ?? '';
        
        if (empty($message)) {
            $this->jsonResponse(['success' => false, 'message' => 'El mensaje no puede estar vacío.'], 400);
        }

        $reply = $this->generateAIResponse($message);
        
        $this->jsonResponse(['success' => true, 'reply' => $reply]);
    }

    private function generateAIResponse($message) {
        $message = mb_strtolower($message);
        
        if (str_contains($message, 'pista') || str_contains($message, 'cancha')) {
            return "Entiendo que tienes una duda sobre las pistas. Actualmente contamos con más de 60 ubicaciones en toda España. ¿Hay alguna ciudad específica sobre la que quieras consultar?";
        }
        
        if (str_contains($message, 'torneo') || str_contains($message, 'competici')) {
            return "Para incidencias en torneos, por favor facilítame el nombre del torneo. Recuerda que los cuadros se generan automáticamente al llegar a 16 inscritos.";
        }
        
        if (str_contains($message, 'nivel') || str_contains($message, 'puntos')) {
            return "Tu nivel se calcula automáticamente en base a tus resultados. Si crees que hay un error en un partido registrado, indícame la fecha del encuentro.";
        }
        
        if (str_contains($message, 'password') || str_contains($message, 'contraseña')) {
            return "Puedes cambiar tu contraseña en la pestaña 'Seguridad' de tu perfil. Si no recuerdas la actual, contacta con el 635 788 410.";
        }

        if (str_contains($message, 'hola') || str_contains($message, 'buenos')) {
            return "¡Hola! Soy el asistente de TennisMatch. Estoy aquí para ayudarte con incidencias o dudas técnicas. ¿Qué te ha traído por aquí?";
        }

        if (str_contains($message, 'gracias')) {
            return "¡De nada! Estoy a tu disposición para lo que necesites. ¡A por todas en la pista!";
        }

        return "He tomado nota de tu incidencia: \"" . htmlspecialchars($message) . "\". He escalado el caso a nuestro equipo humano de soporte. Se pondrán en contacto contigo pronto. ¿Necesitas ayuda con algo más?";
    }
}
