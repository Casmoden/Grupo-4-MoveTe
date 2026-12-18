@extends('layout.master')

@section('title')
    Desafios Iniciais
@endsection

@section('moreCss')
    <link rel="stylesheet" href="{{ asset('css/challenge.css') }}">
@endsection

@section('content')
    <section class="container mt-5 mb-5">~

        <h1 class="text-center mb-4">
            Termos e Condições
        </h1>
        <p class="text-center mb-4">
            Lê atentamente os nossos termos e condições de utilização da plataforma.
        </p>
        <div class="accordion" id="accordionExample">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                        1. Objeto e Aceitação
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Ao navegar e utilizar o site da MoveTe, o utilizador declara estar ciente e concordar com os termos
                        aqui descritos.
                        Estes termos aplicam-se ao acesso aos conteúdos, dicas e eventuais encontros comunitários de corrida
                        e caminhada promovidos por este projeto
                        institucional sem fins lucrativos.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        2. Participação e Encontros Comunitários
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <ul>
                            <li>
                                Inscrições: Caso o site disponibilize encontros ou caminhadas em grupo, as inscrições são
                                gratuitas e devem ser feitas através dos canais indicados.
                            </li>
                            <li>
                                Pontualidade: Nas atividades presenciais em grupo, pedimos respeito pelos horários definidos
                                para não atrasar os restantes participantes.
                            </li>
                            <li>
                                Desistências: Se não puder comparecer a uma atividade com vagas limitadas, agradecemos que
                                avise com antecedência para ceder o lugar a outra pessoa.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        3. Responsabilidades do Participante
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <p>
                            A promoção de uma vida ativa é uma responsabilidade partilhada. O utilizador compromete-se a:
                        </p>
                        <ul>
                            <li>
                                Respeitar os seus próprios limites físicos, progredindo ao seu ritmo.
                            </li>
                            <li>
                                Utilizar vestuário e calçado adequados à prática de caminhada ou corrida.
                            </li>
                            <li>
                                Respeitar as regras de trânsito, os espaços públicos e a natureza durante os percursos.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                        4. Saúde e Isenção de Riscos
                    </button>
                </h2>
                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <ul>
                            <li>
                                Caráter Informativo: Todo o conteúdo do site tem fins exclusivamente motivacionais e
                                informativos, não substituindo
                                o aconselhamento médico ou de profissionais do desporto.
                            </li>
                            <li>
                                Aptidão Física: A prática de exercício físico envolve riscos naturais. Recomendamos uma
                                avaliação médica antes de
                                iniciar qualquer atividade, especialmente em casos de sedentarismo prolongado.
                            </li>
                            <li>
                                Responsabilidade: A participação nas atividades sugeridas ou encontros é feita por conta e
                                risco do próprio utilizador,
                                não sendo a MoveTe responsável por lesões ou acidentes.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                        5. Gratuidade e Propriedade Intelectual
                    </button>
                </h2>
                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <ul>
                            <li>
                                Sem Fins Lucrativos: O acesso ao site e aos seus conteúdos é totalmente gratuito.
                            </li>
                            <li>
                                Direitos de Autor: Os textos, logótipos e materiais do site pertencem à MoveTe e destinam-se
                                apenas a uso pessoal e não comercial.
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                            6. Proteção de Dados (RGPD)
                        </button>
                    </h2>
                    <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Caso o utilizador forneça o seu contacto (ex.: através de formulários ou newsletter), os
                            dados pessoais serão tratados com confidencialidade e utilizados exclusivamente para comunicações
                            relacionadas com o projeto MoveTe, conforme a legislação vigente.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                            7. Boa Convivência e Direito de Exclusão
                        </button>
                    </h2>
                    <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                                    A MoveTe reserva-se o direito de bloquear o acesso ou recusar a participação em atividades a
                                    utilizadores que apresentem comportamentos agressivos, desrespeitosos ou discriminatórios para com a equipa ou outros participantes.
                        </div>
                    </div>
                </div>

    </section>
@endsection
