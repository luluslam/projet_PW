<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

use App\Entity\Profil;
use Doctrine\ORM\EntityManagerInterface;


#[AsCommand(
    name: 'app:charger-profils',
    description: 'Add a short description for your command',
)]
class ChargerProfilsCommand extends Command
{
    public function __construct(private EntityManagerInterface $em)
    {
        parent::__construct();
    }
    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $donnees = [  // Ajout de profils
            ["Lune29", "1998-05-12", "Brest", "Cinéma et randonnée."],
            ["Pixel35", "1995-11-03", "Rennes", "Jeux et cuisine."],
            ["Maree29", "2000-02-18", "Brest", "Musique et voile."],
            ["Escapade", "1993-08-21", "Quimper", "Voyages et lecture."],
            ["GSB", "1993-08-21", "Quimper", "Voyages et lecture."],
            ["GloireBrillante45", "2005-08-14", "Quimper", "Voyages et lecture."],
            ["SpiderMan45400", "2000-08-31", "Rennes", "Voyages et lecture."],
            ["SLGbenjam", "2001-02-16", "Brest", "Voyages et lecture."],
            ["SDKoeoe", "1997-09-09", "Rennes", "Voyages et lecture."],
            ["TheBoss", "1992-08-02", "Brest", "Voyages et lecture."],
            ["GitHub2026", "1993-12-05", "Rennes", "Voyages et lecture."],
            ["Bassem965", "1987-08-22", "Quimper", "Voyages et lecture."],
            ["Greg234", "1995-07-10", "Rennes", "Voyages et lecture."],
            ["ISTICfac", "2001-08-02", "Brest", "Voyages et lecture."],
            ["Efejefe", "2006-12-12", "Rennes", "Voyages et lecture."],
        ];
        $repo = $this->em->getRepository(Profil::class);
        foreach ($donnees as [$pseudo, $date, $ville, $description]) {
            if ($repo->findOneBy(["pseudo" => $pseudo])) {
                continue;
            }
            $profil = new Profil();
            $profil->setPseudo($pseudo);
            $profil->setDateNaissance(new \DateTimeImmutable($date));
            $profil->setVille($ville);
            $profil->setDescription($description);
            $this->em->persist($profil);

            //dump($profil->getId());
        }
        $this->em->flush();
        
        //dump($profil->getId());
        $output->writeln("Profils enregistrés.");
        return Command::SUCCESS;
    }


    protected function configure(): void
    {
        $this
            ->addArgument('arg1', InputArgument::OPTIONAL, 'Argument description')
            ->addOption('option1', null, InputOption::VALUE_NONE, 'Option description')
        ;
    }
}
