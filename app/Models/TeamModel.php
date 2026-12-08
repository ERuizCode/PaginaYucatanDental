<?php

namespace App\Models;

/**
 * Médicos del consultorio.
 *
 * Por ahora los datos viven en este modelo. Cuando se agregue base de datos,
 * basta con que este modelo extienda CodeIgniter\Model y conserve los mismos métodos.
 */
class TeamModel
{
    protected array $team = [
        [
            'name' => 'Dr. Jesús Sánchez',
            'photo' => 'drjesus.jpg',
            'specialty' => 'Aesthetic and Prosthetic Dentistry (C.D.O.R)',
            'specialty_es' => 'Cirujano Dentista Especialista en Odontología Restauradora y Estética',
            'licenses' => [
                'Dentist License Number: 2250276',
                'Especialist License Number: AE01171',
            ],
            'studies' => [
                'Studied at the dental school in Universidad Autonoma de Yucatan (UADY) from 1989 to 1994.',
                'Studied the Speciality of Prosthetic Dentistry In Universidad Autonoma de Yucatan from 1996 to 1998.',
                'Graduated in Diagnosis and Treatment of Lesions of Oral Cavity (U.A.D.Y/Asociacion Dental Yucateca/Instituto Hideyo Noguchi)',
                'Graduated in Periimplantology and Implantology (Universidad Nacional Autonoma de Mexico)',
            ],
        ],
        [
            'name' => 'Dra. Claudia Flota',
            'photo' => 'dra1.jpg',
            'specialty' => 'Orthodontist (C.D.E.O.)',
            'specialty_es' => 'Cirujano Dentista Especialista en Ortodoncia y Ortopedia Dentomaxilofacial',
            'licenses' => [
                'Dentist License Number: 3595307',
                'Especialist License Number: 5315970',
            ],
            'studies' => [
                'Studied dental school in Universidad Autónoma de Yucatán (U.A.D.Y) from 1993 to 1998',
                'Studied the Speciality of Orthodontics in Universidad Autonoma de Yucatán from 2003 to 2005.',
                'Private Practice since 1998',
            ],
        ],
        [
            'name' => 'Dra. Mar Cabrera',
            'photo' => 'dra2.jpg',
            'specialty' => 'Especialista en Rehabilitación Bucal (C.D.E.R.B)',
            'specialty_es' => 'Cirujano Dentista, Especialista Rehabilitación Bucal',
            'licenses' => [
                'Dentist License Number: 5227501',
            ],
            'studies' => [
                'Studied dental school in Universidad Autónoma de Yucatán (U.A.D.Y) from 1993 to 1998',
                'Studied the Speciality of Orthodontics in Universidad Autonoma de Yucatán from 2003 to 2005.',
                'Private Practice since 1998',
            ],
        ],
    ];

    public function findAll(): array
    {
        return $this->team;
    }
}
