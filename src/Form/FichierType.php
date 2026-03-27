<?php
namespace App\Form;

use App\Entity\Fichier;
use App\Entity\User;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

class FichierType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomOriginal')
            ->add('nomServeur')
            ->add('dateEnvoi', DateTimeType::class, [
                'widget' => 'choice',                 // menus déroulants séparés
                'format' => 'dd-MM-yyyy HH:mm',       // ordre des sélects
                'years' => range(date('Y'), date('Y') + 5),
                'hours' => range(0, 23),
                'minutes' => range(0, 59),
                'label' => 'Date d\'envoi',
                'data' => new \DateTime(),
                'html5' => false,                     // important
                'date_widget' => 'choice',            // force juste les selects pour la date
                'time_widget' => 'choice',            // force juste les selects pour l’heure
            ])
            ->add('extension')
            ->add('taille')
            ->add('user', EntityType::class, [
                'class' => User::class,
                'choice_label' => function ($user) {
                    return $user->getNom() . ' ' . $user->getPrenom();
                },
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('u')
                        ->orderBy('u.nom', 'ASC')
                        ->addOrderBy('u.prenom', 'ASC');
                },

            ]);

    }
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Fichier::class,
        ]);
    }
}
