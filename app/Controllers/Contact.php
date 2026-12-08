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
            'first_name' => ['label' => 'First Name', 'rules' => 'required|max_length[60]'],
            'last_name'  => ['label' => 'Last Name', 'rules' => 'required|max_length[60]'],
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
     * Envía la solicitud al correo del consultorio.
     * Si aún no hay servidor SMTP configurado (app/Config/Email.php o .env), solo la registra en writable/logs.
     */
    private function sendEmail(array $data): bool
    {
        $clinic = config('Clinic');
        $body   = sprintf(
            "New appointment request\n\nName: %s %s\nE-mail: %s\nPhone: %s\n\nMessage:\n%s\n",
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'] ?: '-',
            $data['message'],
        );

        if (config('Email')->SMTPHost === '') {
            log_message('info', "Contact form (SMTP not configured):\n{body}", ['body' => $body]);

            return true;
        }

        $email = service('email');
        $email->setTo($clinic->email);
        $email->setReplyTo($data['email'], $data['first_name'] . ' ' . $data['last_name']);
        $email->setSubject('Appointment request - ' . $data['first_name'] . ' ' . $data['last_name']);
        $email->setMessage($body);

        if (! $email->send(false)) {
            log_message('error', 'Contact form email failed: ' . $email->printDebugger(['headers']));

            return false;
        }

        return true;
    }
}
