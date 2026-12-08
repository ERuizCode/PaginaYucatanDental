<?php

namespace App\Models;

/**
 * Opiniones de pacientes.
 *
 * Por ahora los datos viven en este modelo. Cuando se agregue base de datos,
 * basta con que este modelo extienda CodeIgniter\Model y conserve los mismos métodos.
 */
class TestimonialModel
{
    protected array $testimonials = [
        [
            'title' => 'Yucatan Dental is clean and comfortable',
            'text' => 'We have been going to Yucatan Dental for three years now. We are Americans living and working in Merida, Mexico and are so happy to have found Dr. Ruz and Dr. Claudia. Shortly after we arrived our 12 year old son, Dallas, needed some major work done on a tooth but he did not speak much English. We found Dr. Ruz on the internet and read that he spoke English. This made our son’s first visit to a dentist here in Mexico so much easier. Dr. Ruz speaks english very well and is a wonderful doctor! We have been going to his office ever since. We have also seen Dr. Claudia and she is an excellent doctor as well! The office of Yucatan Dental is clean and comfortable and the staff is friendly and very gentle. If you are livng in Merida or planning a visit I would highly recommend Yucatan Dental for any of your dental needs.',
            'author' => 'Jennifer Green',
        ],
        [
            'title' => 'Personal Atention',
            'text' => 'I do enjoy visiting Merida as well as having dental work done by Dr Jesus. The personal attention I received there is something I have not found in this country.',
            'author' => 'Bill N. (yucatanliving.com)',
        ],
        [
            'title' => 'Clean, modern and Sterile',
            'text' => 'I’ve written about Dr. Jesus Sanchez before. His office, in the heart of Merida’s central historic district, is clean, modern and sterile. He has the latest in dentistry equipment. Most importantly to me, dental chicken that I am, his chair-side manner is unmatched. No dentist anywhere has ever made me as comfortable.',
            'author' => 'Susan H. (Internationalliving.com)',
        ],
    ];

    public function findAll(): array
    {
        return $this->testimonials;
    }
}
