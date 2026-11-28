<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    private array $movies = [
        [
            'id' => 1,
            'title' => 'Бегущий в лабиринте',
            'year' => 2014,
            'description' => 'Томас попадает к подросткам, которые пытаются найти выход из огромного лабиринта.'
        ],
        [
            'id' => 2,
            'title' => 'Бегущий в лабиринте: Испытание огнём',
            'year' => 2015,
            'description' => 'Выбравшись из лабиринта, Томас и его друзья проходят новые испытания в разрушенном мире.'
        ],
        [
            'id' => 3,
            'title' => 'Бегущий в лабиринте: Лекарство от смерти',
            'year' => 2018,
            'description' => 'Томас и его друзья отправляются в последний город, чтобы спасти Минхо.'
        ],
        [
            'id' => 4,
            'title' => 'Kingsman: Секретная служба',
            'year' => 2014,
            'description' => 'Эггси получает шанс стать агентом секретной организации и проходит обучение.'
        ],
        [
            'id' => 5,
            'title' => 'Kingsman: Золотое кольцо',
            'year' => 2017,
            'description' => 'Агенты Kingsman и их американские коллеги вместе борются с преступной организацией.'
        ],
        [
            'id' => 6,
            'title' => 'King’s Man: Начало',
            'year' => 2021,
            'description' => 'Во время Первой мировой войны будущие основатели Kingsman раскрывают опасный заговор.'
        ],
        [
            'id' => 7,
            'title' => '1+1',
            'year' => 2011,
            'description' => 'Филипп нанимает Дрисса своим помощником, и между ними постепенно возникает дружба.'
        ]
    ];

    #[Route('/movies', name: 'movie_index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => $this->movies
        ]);
    }

    #[Route('/movies/{id}', name: 'movie_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): Response
    {
        foreach ($this->movies as $movie) {
            if ($movie['id'] === $id) {
                return $this->render('movie/show.html.twig', [
                    'movie' => $movie
                ]);
            }
        }

        throw $this->createNotFoundException('Фильм не найден');
    }

    #[Route('/movies/random', name: 'movie_random', methods: ['GET'])]
    public function random(): Response
    {
        $key = array_rand($this->movies);

        return $this->render('movie/show.html.twig', [
            'movie' => $this->movies[$key]
        ]);
    }
}
