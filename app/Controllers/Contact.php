<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Contact extends BaseController
{
    public function index(): string
    {
        return view('pages/contact');
    }

    /**
     * Valida la solicitud de cita y la envía por correo al consultorio.
     */
    public function send(): RedirectResponse
    {
        // Campo trampa: si un bot lo llena, fingimos éxito sin hacer nada.
        if ($this->request->getPost('website')) {
            return redirect()->to('contact-us')->with('success', 'Thank you! We will contact you soon.');
        }

        $rules = [
            // Sin saltos de línea: el nombre va en el asunto del correo (evita inyección de cabeceras).
            'first_name' => ['label' => 'First Name', 'rules' => 'required|max_length[60]|regex_match[/^[^\r\n]+$/]'],
            'last_name'  => ['label' => 'Last Name', 'rules' => 'required|max_length[60]|regex_match[/^[^\r\n]+$/]'],
            'email'      => ['label' => 'E-mail Address', 'rules' => 'required|valid_email|max_length[120]'],
            'phone'      => ['label' => 'Phone Number', 'rules' => 'permit_empty|max_length[30]|regex_match[/^[0-9+()\-\s.]+$/]'],
            'message'    => ['label' => 'Message', 'rules' => 'required|min_length[10]|max_length[3000]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $data = $this->validator->getValidated();

        if (! $this->sendEmail($data)) {
            return redirect()->back()->withInput()
                ->with('error', 'We could not send your request right now. Please email us directly.');
        }

        return redirect()->to('contact-us')->with('success', 'Thank you! Your request was sent. We will contact you soon.');
    }

    /**
     * Envía la solicitud al correo del consultorio usando el SMTP configurado en .env
     * (en desarrollo, Mailpit de Laragon; en producción, el SMTP del hosting).
     *
     * Los datos del paciente nunca se escriben en los logs.
     */
    private function sendEmail(array $data): bool
    {
        if (config('Email')->SMTPHost === '') {
            log_message('error', 'Contact form: SMTP is not configured, the request could not be delivered.');

            return false;
        }

        $name = $data['first_name'] . ' ' . $data['last_name'];
        $body = sprintf(
            "New appointment request from the website\n\nName: %s\nE-mail: %s\nPhone: %s\n\nMessage:\n%s\n",
            $name,
            $data['email'],
            $data['phone'] ?: '-',
            $data['message'],
        );

        $email = service('email');
        $email->setTo(config('Clinic')->email);
        $email->setReplyTo($data['email'], $name);
        $email->setSubject('Appointment request - ' . $name);
        $email->setMessage($body);

        if (! $email->send(false)) {
            // Solo el diálogo con el servidor SMTP, sin cabeceras ni cuerpo (contienen datos del paciente).
            log_message('error', 'Contact form email failed: {debug}', ['debug' => $email->printDebugger([])]);

            return false;
        }

        return true;
    }
}
