<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\University;

class UniversitiesSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Eastern Zone' => [
                'University' => [
                    'University of Nigeria',
                    'Nnamdi Azikiwe University',
                    'Enugu State University of Science & Technology',
                    'Imo State University (Evans Enwerem)',
                    'Anambra State University Uli',
                    'Anambra State University of Science & Technology Uli',
                    'Ebonyi State University',
                    'Michael Opara University Umudike',
                    'Madonna University',
                    'Federal University of Technology Owerri',
                    'Abia State University',
                    'Alex Ekwueme University, Ndufu-Alike, Ebonyi State',
                ],
                'Polytechnic' => [
                    'Akanu Ibiam Federal Polytechnic',
                    'Federal Polytechnic Oko',
                    'Institute of Management Technology (IMT)',
                    'Federal Polytechnic Nekede',
                    'Abia State Polytechnic',
                    'Our Saviour Inst of Science Agriculture & Technology',
                    'Alvan Ikoku College of Education, Owerri',
                    'Federal College of Education Umuneze',
                ],
            ],
            'Western Zone' => [
                'University' => [
                    'Bowen University',
                    'University of Agriculture Abeokuta (UNAAB)',
                    'National Open University (NOUN)',
                    'Olabisi Onabanjo University',
                    'Covenant University',
                    'University of Ilorin',
                    'Lagos State University',
                    'Adekunle Ajasin University',
                    'Babcock University',
                    'Ajayi Crowther University',
                    'Federal University of Technology Akure (FUTA)',
                    'Obafemi Awolowo University',
                    'University of Ibadan',
                    'Tai Solarin University of Education',
                    'University of Lagos',
                    'Ladoke Akintola University',
                    'Crawford University',
                    'Bells University of Tech',
                    'Ekiti State University',
                    'Osun State University',
                    'Al-Hikmah University, Ilorin',
                    'Crescent University, Abeokuta',
                    "Redeemer's University",
                    'Caleb University',
                    'Lead City University',
                    'Land Mark University',
                    'Wesley University of Science & Technology, Ondo (WUSTO)',
                    'Kwara State University Malete',
                    'Oduduwa University',
                    'Adeleke University',
                    'Joseph Ayo Babalola University',
                    'Kings University',
                    'Afe Babalola University, Ado Ekiti',
                ],
                'Polytechnic' => [
                    'Federal Polytechnic Ede',
                    'Ibadan Polytechnic',
                    'Federal Polytechnic Ado-Ekiti',
                    'Lagos State Polytechnic (LASPOTECH)',
                    'Moshood Abiola Polytechnic',
                    'Federal Polytechnic Ilaro',
                    'Kwara State Polytechnic',
                    'Federal Polytechnic Offa',
                    'Yaba College of Technology (YABATECH)',
                    'Grace Polytechnic',
                    'Osun State College of Education',
                    'Abraham Adesanya Polytechnic Ijebu-Igbo',
                    'Osun State Polytechnic Iree',
                    'Osun State College of Technology Esa-Oke',
                    'Lagos City Polytechnic',
                    'Federal College of Education Akoka',
                    'Rufus Giwa Polytechnic, Owo',
                    'Federal College of Forestry, Ibadan',
                    'Michael Otedola College of Primary Education, Noforija, Epe',
                    'DS Adegbenro ICT Polytechnic',
                    'Oyo State College of Agriculture & Technology',
                    'Ogun State Institute of Technology, Igbesa',
                    'Gateway (ICT) Polytechnic',
                ],
            ],
            'Northern Zone' => [
                'University' => [
                    'Federal University of Technology, Minna (FUTMINNA)',
                    'University of Agriculture Makurdi',
                    'Kogi State University',
                    'Usmanu Danfodiyo University',
                    'University of Abuja',
                    'Benue State University',
                    'University of Maiduguri',
                    'Abubakar Tafawa Balewa University (ATBU)',
                    'Bayero University',
                    'Federal University of Technology Yola (Modibbo Adama University of Technology Yola)',
                    'Ahmadu Bello University',
                    'University of Jos',
                    'Nasarawa State University Keffi',
                    'Kaduna State University',
                    'Federal University Wukari',
                    'Adamawa State University',
                ],
                'Polytechnic' => [
                    'Muhammad Abdullahi Wase Poly',
                    'Federal Polytechnic Nasarawa',
                    'Plateau State Polytechnic',
                    'Nuhu Bamali Polytechnic',
                    'Federal Polytechnic Bida',
                    'Benue State Polytechnic',
                    'Federal Polytechnic Bauchi',
                    'Federal Polytechnic Idah',
                    'Kaduna Polytechnic',
                    'Ramat Polytechnic Maiduguri',
                    'Kogi State Polytechnic',
                    'Federal Polytechnic Mubi',
                    'Federal College of Education Yola',
                    'Kashim Ibrahim College of Education',
                    'Borno College of Education',
                    'Niger State College of Education',
                    'Shehu Shagari College of Education',
                    'College of Education Gindiri',
                    'The Polytechnic of Sokoto',
                    "Umaru Musa Yar'adua Polytechnic",
                    'Kano State Polytechnic',
                    'Hussaini Adamu Federal Polytechnic, Kazaure, Jigawa',
                    "National Teachers' Institute Kaduna",
                    'Fidei Polytechnic Gboko',
                    'Federal College of Wildlife Management, New Bussa',
                    'Hassan Usman Katsina Polytechnic',
                    'Waziri Umaru Federal Polytechnic Bernin Kebbi',
                    'Federal College of Education (Technical) Gusau-Zamfara',
                    'College of Agriculture, Jalingo, Taraba State',
                ],
            ],
            'Southern Zone' => [
                'University' => [
                    'Ambrose Alli University',
                    'University of Calabar',
                    'University of Benin',
                    'Petroleum Training Institute Warri',
                    'University of Uyo',
                    'Delta State University',
                    'CRUTECH, Obubra',
                    'River State University of Science & Technology',
                    'University of Port-Harcourt',
                    'Igbenedion University',
                    'Niger Delta University, Bayelsa',
                    'Ignatius Ajuru University of Education, Port Harcourt',
                    'Benson Idahosa University',
                ],
                'Polytechnic' => [
                    'Auchi Polytechnic Auchi',
                    'Institute of Technology & Management',
                    'Delta State Polytechnic, Ozoro',
                    'Delta State Polytechnic, Ogwash-Uku',
                    'Delta State Polytechnic, Otefe Oghara',
                    'Akwa Ibom State Polytechnic, Ikot Osurua',
                    'River State Polytechnic (Kenule Beeson Saro-Wiwa Polytechnic)',
                    'Rivers State College of Education Rumuolumeni',
                    'Maritime Academy of Nigeria Oron',
                ],
            ],
            'Foreign' => [
                'Foreign Certificate' => [
                    'Accra Institute of Technology',
                ],
            ],
        ];

        foreach ($data as $zone => $categories) {
            foreach ($categories as $category => $universities) {
                foreach ($universities as $name) {
                    University::updateOrCreate(
                        ['name' => $name],
                        ['zone' => $zone, 'category' => $category]
                    );
                }
            }
        }
    }
}