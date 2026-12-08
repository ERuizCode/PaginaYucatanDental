<?php

namespace App\Models;

/**
 * Servicios dentales con precios aproximados (MX pesos).
 *
 * Por ahora los datos viven en este modelo. Cuando se agregue base de datos,
 * basta con que este modelo extienda CodeIgniter\Model y conserve los mismos métodos.
 */
class ServiceModel
{
    protected array $services = [
        [
            'slug' => 'composites-fillings',
            'name' => 'Composites (fillings)',
            'description' => 'Instead of using metals or silver-mercury alloys, we use a composite matrix with a nonmetric ceramic filling. This results in a material that has the strength and aesthetic appearance similar to natural teeth. Also, the material is biologically neutral and compatible with the natural tooth structure.',
            'cost' => '$1,400- $1600 MX pesos per unit. Standard size cavity.',
            'duration' => '1 day if no more than 3 or 4 standard fillings',
            'notes' => 'Water coolant is used to avoid vaporization of the mercury.
Special amalgam “Cold Burs” are used to avoid high temperatures while removing the amalgam. This also avoids the vaporization.
High pressure ejection effectively eliminates the amalgam residuals and any vapor that could have being created.',
        ],
        [
            'slug' => 'inlays-onlays',
            'name' => 'Inlays/Onlays',
            'description' => 'Solid ceramic fillings for big cavities. When a cavity is too large for the maximal safe performance of a composite, it is necessary to use a stronger material for the filling. This filling is created by a CAD/CAM robotic and software system which is able to achieve an excellent aesthetic and seal on the existing tooth structure.',
            'cost' => '$8,600 MX pesos',
            'duration' => '4-6 days. More than two onlays would require more time. *Subject to Schedule availability.',
            'notes' => '',
        ],
        [
            'slug' => 'crowns-porcelain-fused-to-metal',
            'name' => 'Crowns: Porcelain Fused to Metal',
            'description' => 'Crowns with a thin metallic structure and a porcelain covering. These are standard crowns, and are both effective and long-lasting. They are the standard choice for back teeth, bridges and some anterior teeth. Good aesthetic.',
            'cost' => '$9,200 MX pesos per unit (includes a temporary crown and any required X-rays)',
            'duration' => '4-6 days, divided in two or more visits depending on the number of crowns. If many crowns are needed, the time elapsed can be considerable. *Subject to schedule availability.',
            'notes' => '',
        ],
        [
            'slug' => 'crowns-e-max-full-ceramic-jacket',
            'name' => 'Crowns: E-max Full Ceramic Jacket',
            'description' => 'Ideal for anterior teeth because it’s remarkable translucency and natural looking. Crowns with no metal inside. These are a solid piece of biologically neutral material that are strong and natural-looking. They are an excellent choice for any anterior or posterior single tooth. These crowns are created by a CAD/CAM robotic and software system, and are made from a Lithium Disulfate solid block. The most remarkable aspect of these crowns are the excellent aesthetic, and the neutral reaction from the body.',
            'cost' => '$9,200 MX pesos per unit. (Includes a temporary crown and any required X-rays)',
            'duration' => '5-6 days, divided in two or more visits depending on the number of crowns. If many crowns are needed, the time elapsed can be considerable. *Subject to schedule availability.',
            'notes' => '',
        ],
        [
            'slug' => 'crowns-zirconia-cad-cam',
            'name' => 'Crowns: Zirconia Cad-CAM',
            'description' => 'Ideal for posterior and some anterior teeth, and the best material for bridges due to its extraordinary strength and resistance. Crowns with Zirconia internal structure and a e-max covering. Zirconia is the strongest nonmetallic structure for crowns and bridges. It is strong as steel. A crown made of Zirconia will avoid the use of metals and provide a natural-looking tooth with exceptional strength. The Zirconia structure is created by a CAD/CAM robotic and software system, which allows us to achieve a perfect fit and seal on the tooth core.',
            'cost' => '$9,200 MX pesos per unit. (includes a temporary crown and any required X-rays)',
            'duration' => '5-6 days, divided in two or more visits depending on the number of crowns. If many crowns are needed, the time elapsed can be considerable. *Subject to schedule availability.',
            'notes' => '',
        ],
        [
            'slug' => 'laminated-veneers',
            'name' => 'Laminated Veneers',
            'description' => 'Full Ceramic veneers provide extraordinary aesthetic appearance with minimal invasion into the tooth structure. This is the best option when aesthetics are the only concern and there is no major structural damage to the teeth and no malfunction of the masticatory system. Performed in E-max CAD-CAM are strong and natural looking with a remarkable translucency.',
            'cost' => '$9,200 MX pesos per unit (includes a temporary crown and any required X-rays)',
            'duration' => '3-8 days divided in two or more visits depending on the number of veneers.*Subject to schedule availability.',
            'notes' => '',
        ],
        [
            'slug' => 'bridges-porcelain-fused-to-metal-fixed',
            'name' => 'Bridges: Porcelain Fused to Metal (fixed)',
            'description' => 'Fixed bridges. These appliances are fixed prostheses made of a metallic internal structure, with porcelain coverings to cover short edentulous areas (areas without teeth). The two parts of a bridge are the “pillars” and the “pontics”. The pillars are the existing teeth to which the bridge is fixed. The pontics are the “fake teeth” that cover the edentulous area.',
            'cost' => '$8,900 MX pesos per unit.',
            'duration' => '5-8 days divided in two or more visits depending on the number of units. *Subject to schedule availability.',
            'notes' => 'One bridge can consist of three or more pontics, depending on the extension of the edentulous area and the retention and support requirements of the pillars. Each pillar and pontic is considered one unit each. In some circumstances, osteintegrated titanium implants can be substituted for fixed bridges, avoiding the need for pillar preparation and crowning.',
        ],
        [
            'slug' => 'bridges-full-zirconia-fixed',
            'name' => 'Bridges: Full Zirconia (Fixed)',
            'description' => 'Non-metallic fixed bridges with full Zirconia structure. Zirconia is the strongest nonmetallic structure for crowns and bridges; it is strong as steel. Using Zirconia avoids the use of metals and provides natural-looking and exceptionally strong bridges. The Zirconia structure is created by a CAD/CAM robotic and software system, which allows us to achieve a perfect fit and seal on the tooth core.',
            'cost' => '$9,2000 MX pesos per unit. Units are the pillars and pontics of lost teeth. One bridge can consist of three or more units depending on the extension on the edentulous area and the requirments of retention and support from the pillars.',
            'duration' => '6-14 days divided in two or more visits depending on the number of units.',
            'notes' => 'One bridge can consist of three or more pontics, depending on the extension of the edentulous area and the retention and support requirements of the pillars. Each pillar and pontic is considered one unit each. In some circumstances, osteintegrated titanium implants can be substituted for fixed bridges, avoiding the need for pillar preparation and crowning.',
        ],
        [
            'slug' => 'root-canal',
            'name' => 'Root Canal',
            'description' => '',
            'cost' => '$4,000 – 4,500 MX pesos per tooth. (Depends on the number of internal canals)',
            'duration' => '2 hours if tooth is not infected. It can be up to 6 days divided into two appointments if there is an active infection. If the tooth is infected, medication has to be applied “in situ” (inside each canal) to exterminate bacterial activity. This is the time it takes to obtain an adequate sterile environment. Oral or IM Antibiotics help a lot in this situation but cannot get inside the canal. Therefore, the internal canal medication is mandatory.*Time frame is also subject to schedule availability.',
            'notes' => '',
        ],
        [
            'slug' => 'post-and-buildup-core',
            'name' => 'Post and Buildup core',
            'description' => 'Almost every tooth that requires a root canal also requires a post and buildup core to retain the crown. Posts are carbon fiber or preformed fiberglass, and core build ups are made from composite cores.',
            'cost' => '$2,400 MX pesos each. (For every additional fiberglass or carbon fiber post if required in the same tooth or if larger composite core is required, an additional charge of $20 USD each).',
            'duration' => 'One appointment of 60 minutes or more.*Subject to schedule availability.',
            'notes' => '',
        ],
        [
            'slug' => 'cleaning',
            'name' => 'Cleaning',
            'description' => 'Very conscientious cleaning that involves ultrasonic and manual scaling.',
            'cost' => '$800 MX pesos.',
            'duration' => 'One appointment of 60 minutes or more.',
            'notes' => '',
        ],
        [
            'slug' => 'deep-scaling',
            'name' => 'Deep Scaling',
            'description' => 'Root planing and cleaning with the elimination of residuals and damaged tissue from pockets. This procedure is performed in order to obtain a new union between the gum and the root surface, and to close or control the growing of pockets. This procedure is used for medium-depth pockets.',
            'cost' => '$2,500 MX pesos per quadrant',
            'duration' => '1 hour per quadrant- *Subject to schedule availability.',
            'notes' => 'For Periodontal problems. Requires novocaine.',
        ],
        [
            'slug' => 'periodontal-surgery',
            'name' => 'Periodontal Surgery',
            'description' => 'Surgical root planing and cleaning with damaged tissue removal. This procedure is used for extensive and deep pockets. The gum is deflected and replaced after the procedure with stitches.',
            'cost' => '$3,800 MX pesos per quadrant',
            'duration' => '1.5 hour or more per quadrant. *Subject to schedule availability.',
            'notes' => '',
        ],
        [
            'slug' => 'tooth-extraction',
            'name' => 'Tooth Extraction',
            'description' => 'Surgical extraction of the wisdom tooth',
            'cost' => '$3,000 – 4,500 MX pesos per tooth',
            'duration' => '1 to 1.5 hour. *Subject to schedule availability',
            'notes' => '',
        ],
        [
            'slug' => 'wisdom-teeth-extraction',
            'name' => 'Wisdom Teeth Extraction',
            'description' => 'Surgical extraction of the wisdom tooth',
            'cost' => '$4,500 – 5,500 MX pesos per tooth',
            'duration' => '1 to 1.5 hour. *Subject to schedule availability.',
            'notes' => '',
        ],
        [
            'slug' => 'bone-graft',
            'name' => 'Bone Graft',
            'description' => 'When there is not enough existing bone to anchor an oseointegrated implant in position, or when a bone defect won’t allow complete coverage for the implant, the use of synthetic bone and collagen membranes is necessary. Many times, the bone graft is needed to prepare the existing bone for the osteointegrated implant a few months later.',
            'cost' => '$5,000 – 9,000 MX pesos depending on the amount of bone and collagen membrane required.',
            'duration' => '1.5 hr. *Subject to schedule availability.',
            'notes' => '',
        ],
        [
            'slug' => 'implant-osteointegrated-titanium-implant-surgical-step',
            'name' => 'Implant, Osteointegrated titanium Implant (Surgical Step)',
            'description' => 'An osteointegrated implant with a titanium appliance replacing a tooth or group of teeth. This implant is fixed using a microintegration between the titanium and the bone. This is called “osteointegraton” and is a solid union between the bone and the titanium post (osteointegrated implant). The crown is placed over this post.',
            'cost' => '$16,500 – 25,000 MX pesos. Includes osteointegrated titanium implant. Does not include the titanium post/abutment or Zirconia crown or any bone raft.',
            'duration' => '1.5 hours if it is only one or two colaterals. More time will be required if more implants are being done or if a bone graft is required. *Subject to schedule availability.',
            'notes' => 'A dental implant designed to replace a single tooth is composed of three parts. 1) The titanium implant that fuses with the jawbone 2) The abutment, which fits over the titanium implant and 3) The crown which fits over the post abutment. Cost of a single complete tooth: $16,500 – 25,000 MX pesos. (According with the brand and particularars of every situation).',
        ],
        [
            'slug' => 'implant-post-abutment-and-crown-for-osteointegrated-titanium-implant-prosthetic-step',
            'name' => 'Implant Post (abutment) and Crown for osteointegrated titanium implant (Prosthetic Step)',
            'description' => 'The post abutment is a titanium appliance attached to the osteointegrated titanium implant (inside the bone) and connects it to the final Zirconia crown. This step finishes the implant process.',
            'cost' => '$14,500 MX pesos. Includes titanium post abutment and Zirconia crown. Does not include the osteointegrated implant.',
            'duration' => '6-10 days, divided into two or more visits depending on the amount of required units.*Subject to schedule availability.',
            'notes' => 'A dental implant designed to replace a single tooth is composed of three parts. 1) The Titanium implant that fuses with the jawbone 2) The abutment, which fits over the Titanium implant and 3) The crown which fits over the post abutment. Cost of a single complete tooth: $16,500 – $25,000 MX pesos. (According with the brand)',
        ],
        [
            'slug' => 'partial-dentures',
            'name' => 'Partial Dentures',
            'description' => 'Partial dentures are prosthetic appliances designed to supply teeth in the edentulous areas (areas without teeth) where fixed bridges are not possible. They are removable structures attached to existing teeth. They are built from a wide variety of materials, such as Polymeric resin and thermonylon and are a combination of metallic structure, retainers, polymeric base and teeth.',
            'cost' => '$16,000 MX pesos per arch. (Cost depends on material used, design and type of retention)',
            'duration' => '10 days or more. *Subject to schedule availability.',
            'notes' => '',
        ],
        [
            'slug' => 'full-dentures',
            'name' => 'Full Dentures',
            'description' => 'Full arch dentures are for totally edentulous (without teeth) top or bottom arch patients. A full arch denture is a removable tooth replacement option for those who need all their teeth replaced. It is made from thermoinjected polymeric resin.',
            'cost' => '$12,000 MX pesos per arch',
            'duration' => '10 days or more. If extractions are needed, the time frame can get notoriously elapsed depending on the number of teeth extracted, the mouth area, and the difficult for extractions. *Subject to schedule availability.',
            'notes' => '',
        ],
        [
            'slug' => 'bleaching',
            'name' => 'Bleaching',
            'description' => 'Light activated bleaching for one single appointment. Incluides complete cleaning and polishing.',
            'cost' => '$3,500 MX pesos',
            'duration' => '2 hours with cleaning included. *Subject to schedule availability.',
            'notes' => '',
        ],
    ];

    /**
     * Todos los servicios.
     */
    public function findAll(): array
    {
        return $this->services;
    }

    /**
     * Un servicio por su slug, o null si no existe.
     */
    public function findBySlug(string $slug): ?array
    {
        foreach ($this->services as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }
}
