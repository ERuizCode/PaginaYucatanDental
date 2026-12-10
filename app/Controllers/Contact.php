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
            return redirect()->to(page_url('contact-us'))->with('success', lang('Site.form.success'));
        }

        $rules = [
            // Sin saltos de línea: el nombre va en el asunto del correo (evita inyección de cabeceras).
            'first_name' => ['label' => lang('Site.form.firstName'), 'rules' => 'required|max_length[60]|regex_match[/^[^\r\n]+$/]'],
            'last_name'  => ['label' => lang('Site.form.lastName'), 'rules' => 'required|max_length[60]|regex_match[/^[^\r\n]+$/]'],
            'email'      => ['label' => lang('Site.form.email'), 'rules' => 'required|valid_email|max_length[120]'],
            'phone'      => ['label' => lang('Site.form.phone'), 'rules' => 'permit_empty|max_length[30]|regex_match[/^[0-9+()\-\s.]+$/]'],
            'message'    => ['label' => lang('Site.form.message'), 'rules' => 'required|min_length[10]|max_length[3000]'],
            // Consentimiento del Aviso de Privacidad (LFPDPPP): obligatorio para enviar.
            'privacy' => [
                'label'  => lang('Site.form.consentLink'),
                'rules'  => 'required|in_list[1]',
                'errors' => ['required' => lang('Site.form.consentError'), 'in_list' => lang('Site.form.consentError')],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $data = $this->validator->getValidated();

        if (! $this->sendEmail($data)) {
            return redirect()->back()->withInput()
                ->with('error', lang('Site.form.sendError'));
        }

        return redirect()->to(page_url('contact-us'))->with('success', lang('Site.form.success'));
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
        // El consultorio recibe el correo siempre en español, sin importar el idioma del sitio;
        // la línea "Idioma" indica en cuál llenó el formulario el visitante.
        $es = static fn (string $key, array $args = []): string => lang('Site.form.' . $key, $args, 'es');

        $body = sprintf(
            "%s

%s: %s
%s: %s
%s: %s
%s: %s
%s: %s

%s:
%s
",
            $es('mailIntro'),
            $es('mailName'),
            $name,
            $es('mailEmail'),
            $data['email'],
            $es('mailPhone'),
            $data['phone'] ?: '-',
            $es('mailLanguage'),
            $es(current_locale() === 'en' ? 'mailLangEn' : 'mailLangEs'),
            $es('mailPrivacy'),
            $es('mailYes'),
            $es('mailMessage'),
            $data['message'],
        );

        $email = service('email');
        $email->setTo(config('Clinic')->email);
        $email->setReplyTo($data['email'], $name);
        $email->setSubject($es('mailSubject', [$name]));
        $email->setMessage($body);

        if (! $email->send(false)) {
            // Solo el diálogo con el servidor SMTP, sin cabeceras ni cuerpo (contienen datos del paciente).
            log_message('error', 'Contact form email failed: {debug}', ['debug' => $email->printDebugger([])]);

            return false;
        }

        return true;
    }
}
