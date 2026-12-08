<?php

return [
    'ServicesBundle' => new \Symfony\Component\DependencyInjection\Kernel\ServicesBundle(),
    'ConsoleBundle' => new \Symfony\Component\Console\ConsoleBundle(),
    'FrameworkBundle' => new \Symfony\Bundle\FrameworkBundle\FrameworkBundle(),
    'NelmioCorsBundle' => new \Nelmio\CorsBundle\NelmioCorsBundle(),
    'DoctrineBundle' => new \Doctrine\Bundle\DoctrineBundle\DoctrineBundle(),
    'DoctrineMigrationsBundle' => new \Doctrine\Bundle\MigrationsBundle\DoctrineMigrationsBundle(),
    'SecurityBundle' => new \Symfony\Bundle\SecurityBundle\SecurityBundle(),
    'MakerBundle' => new \Symfony\Bundle\MakerBundle\MakerBundle(),
    'LexikJWTAuthenticationBundle' => new \Lexik\Bundle\JWTAuthenticationBundle\LexikJWTAuthenticationBundle(),
];
