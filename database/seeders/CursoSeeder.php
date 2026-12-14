<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use App\Models\Curso;
use App\Models\Area;

class CursoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $areas = Area::pluck('id', 'slug');
        Curso::create([
            'nome' => 'Desenvolvimento Web e Dispositivos Móveis',
            'area_id' => $areas['informatica'],
            'descricao' => 'Este curso tem como objetivo formar profissionais capazes de desenvolver aplicações web e móveis, utilizando tecnologias modernas e boas práticas de programação.',
            'duracao' => '2 anos',
            'nivel' => 'Técnico Superior Profissional',
            'vagas' => 30,
            'inscritos' => 20,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Curso::create([
            'nome' => 'Desenvolvimento de Produtos Multimédia',
            'area_id' => $areas['multimedia'],
            'descricao' => 'Este curso tem como objetivo formar profissionais capazes de criar produtos multimédia, utilizando ferramentas e técnicas de design, animação e edição de vídeo.',
            'duracao' => '2 anos',
            'nivel' => 'Técnico Superior Profissional',
            'vagas' => 25,
            'inscritos' => 25,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Curso::create([
            'nome' => 'Comunicação e Marketing Digital',
            'area_id' => $areas['marketing'],
            'descricao' => 'Este curso tem como objetivo formar profissionais capazes de desenvolver estratégias de comunicação e marketing digital, utilizando redes sociais, SEO e outras ferramentas online.',
            'duracao' => '2 anos',
            'nivel' => 'Técnico Superior Profissional',
            'vagas' => 20,
            'inscritos' => 11,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Curso::create([
            'nome' => 'Engenharia Informática',
            'area_id' => $areas['informatica'],
            'descricao' => 'Este curso tem como objetivo formar profissionais capazes de projetar, desenvolver e manter sistemas informáticos complexos, utilizando metodologias de engenharia de software.',
            'duracao' => '3 anos',
            'nivel' => 'Licenciatura',
            'vagas' => 40,
            'inscritos' => 40,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Curso::create([
            'nome' => 'Gestão de Empresas',
            'area_id' => $areas['gestao'],
            'descricao' => 'Este curso tem como objetivo formar profissionais capazes de gerir empresas e organizações, utilizando técnicas de gestão financeira, recursos humanos e marketing.',
            'duracao' => '3 anos',
            'nivel' => 'Licenciatura',
            'vagas' => 30,
            'inscritos' => 30,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
