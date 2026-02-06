<?php



namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class NewMemberType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {

        $builder
            ->add('member', TextareaType::class, ['required' => false, 'label' => 'label.NewParticipantsAddress', 'help' => 'help.NoMultipleEmail', 'translation_domain' => 'form'])
            ->add('moderator', TextareaType::class, ['required' => false, 'label' => 'label.EnterModeratorEmail', 'help' => 'help.NoMultipleEmail', 'translation_domain' => 'form'])
            ->add('submit', SubmitType::class, ['attr' => ['class' => 'btn btn-primary'], 'label' => 'label.SendInvitationEmail', 'translation_domain' => 'form']);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(
            [

            ]
        );
    }
}
