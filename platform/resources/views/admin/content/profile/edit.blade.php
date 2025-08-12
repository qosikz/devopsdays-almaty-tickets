@extends('admin.admin')

@section('content')
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Изменить данные</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li class="active">Изменить данные</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-box">
                    <div class="card-head">
                        <header>Изменить данные</header>
                    </div>
                    <form method="post" action="{{route('update.profile')}}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="card-body row">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @csrf
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" id="firstname"
                                           name="firstname"
                                           value="{{auth()->user() ? auth()->user()->firstname : ''}}"
                                    >
                                    <label class="mdl-textfield__label">Имя</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="lastname"
                                           value="{{(auth()->user()) ? auth()->user()->lastname : ''}}"
                                           id="lastname">
                                    <label class="mdl-textfield__label">Фамилия</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="middlename"
                                           value="{{auth()->user() ? auth()->user()->middlename : ''}}"
                                           id="middlename">
                                    <label class="mdl-textfield__label">Очество</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="phone"
                                           value="{{auth()->user() ? auth()->user()->phone : ''}}"
                                           id="phone">
                                    <label class="mdl-textfield__label">Телефон</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="email"
                                           value="{{auth()->user() ? auth()->user()->email : ''}}"
                                           id="email">
                                    <label class="mdl-textfield__label">Почта</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="location"
                                           value="{{auth()->user() ? auth()->user()->location : ''}}"
                                           id="location">
                                    <label class="mdl-textfield__label">Локация</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="education"
                                           value="{{auth()->user() ? auth()->user()->education : ''}}"
                                           id="education">
                                    <label class="mdl-textfield__label"> Образования</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="position"
                                           value="{{auth()->user() ? auth()->user()->position : ''}}"
                                           id="position">
                                    <label class="mdl-textfield__label"> Уровень</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="link_linkedin"
                                           value="{{auth()->user() ? auth()->user()->link_linkedin : ''}}"
                                           id="link_linkedin">
                                    <label class="mdl-textfield__label"> Линкедин</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="text" name="link_telegram"
                                           value="{{auth()->user() ? auth()->user()->link_telegram : ''}}"
                                           id="link_telegram">
                                    <label class="mdl-textfield__label"> Телеграмм</label>
                                </div>
                            </div>
                            <div class="col-lg-6 p-t-20">
                                <div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                    <input class="mdl-textfield__input" type="file" name="photo"
                                           id="photo">
                                    <label class="mdl-textfield__label">Фото</label>
                                </div>
                            </div>
                            <div id="technologies" class="row">
                                @if(auth()->user() && auth()->user()->technologies)
                                    @forelse(auth()->user()->technologies as $technology)
                                        @if($loop->iteration == 1)
                                            <div class="row">
                                                <div class="col-md-5 p-t-20">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <input class="mdl-textfield__input" type="text"
                                                               name="technology_name[]"
                                                               id="name" value="{{$technology->name ?? ''}}">
                                                        <label class="mdl-textfield__label">Название технологии</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-5 p-t-20">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <input class="mdl-textfield__input" type="text"
                                                               name="technology_level[]"
                                                               id="tech_level" value="{{$technology->level ?? ''}}">
                                                        <label class="mdl-textfield__label">Уровень технологии</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 p-t-20">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <button class="btn btn-success" type="button"
                                                                id="add_technology">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                 height="16"
                                                                 fill="currentColor" class="bi bi-plus"
                                                                 viewBox="0 0 16 16">
                                                                <path
                                                                    d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"></path>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="row">
                                                <div class="col-md-5 p-t-20">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <input class="mdl-textfield__input" type="text"
                                                               name="technology_name[]"
                                                               id="name" value="{{$technology->name ?? ''}}">
                                                        <label class="mdl-textfield__label">Название технологии</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-5 p-t-20">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <input class="mdl-textfield__input" type="text"
                                                               name="technology_level[]"
                                                               id="tech_level" value="{{$technology->level ?? ''}}">
                                                        <label class="mdl-textfield__label">Уровень технологии</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 p-t-20">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <button class="btn btn-danger" type="button"
                                                                id="remove_technology">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                 height="16"
                                                                 fill="currentColor" class="bi bi-x-lg"
                                                                 viewBox="0 0 16 16">
                                                                <path fill-rule="evenodd"
                                                                      d="M13.854 2.146a.5.5 0 0 1 0 .708l-11 11a.5.5 0 0 1-.708-.708l11-11a.5.5 0 0 1 .708 0Z"></path>
                                                                <path fill-rule="evenodd"
                                                                      d="M2.146 2.146a.5.5 0 0 0 0 .708l11 11a.5.5 0 0 0 .708-.708l-11-11a.5.5 0 0 0-.708 0Z"></path>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @empty
                                        <div class="row">
                                            <div class="col-md-5 p-t-20">
                                                <div
                                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                    <input class="mdl-textfield__input" type="text"
                                                           name="technology_name[]"
                                                           id="technology_name">
                                                    <label class="mdl-textfield__label">Название технологии</label>
                                                </div>
                                            </div>
                                            <div class="col-md-5 p-t-20">
                                                <div
                                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                    <input class="mdl-textfield__input" type="text"
                                                           name="technology_level[]"
                                                           id="technology_level">
                                                    <label class="mdl-textfield__label">Уровень технологии</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2 p-t-20">
                                                <div
                                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                    <button class="btn btn-success" type="button" id="add_technology">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                             fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                                                            <path
                                                                d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforelse
                                @endif
                            </div>
                            <div id="work_experiencies" class="row">
                                <h2 class="m-auto">Места работы</h2>
                                @if(auth()->user() && auth()->user()->workExperiencies)
                                    @forelse(auth()->user()->workExperiencies as $workExperiency)
                                        @if($loop->iteration == 1)
                                            <div class="row">
                                                <div class="col-md-5">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <input class="mdl-textfield__input" type="text"
                                                               name="work_experiency_year[]"
                                                               id="work_experiency_year"
                                                               value="{{$workExperiency->year ?? ''}}">
                                                        <label class="mdl-textfield__label">Год опыта работы</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-5 ">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <input class="mdl-textfield__input" type="text"
                                                               name="work_experiency_position[]"
                                                               id="work_experiency_position"
                                                               value="{{$workExperiency->position ?? ''}}">
                                                        <label class="mdl-textfield__label">Позиция работы</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <input class="mdl-textfield__input" type="text"
                                                               name="work_experiency_place[]"
                                                               id="work_experiency_place"
                                                               value="{{$workExperiency->place ?? ''}}">
                                                        <label class="mdl-textfield__label">Место работы</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-5 ">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <input class="mdl-textfield__input" type="text"
                                                               name="work_experiency_description[]"
                                                               id="work_experiency_description"
                                                               value="{{$workExperiency->description ?? ''}}">
                                                        <label class="mdl-textfield__label">Описание работы</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 ">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <button class="btn btn-success" type="button"
                                                                id="add_work_experiency">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                 height="16"
                                                                 fill="currentColor" class="bi bi-plus"
                                                                 viewBox="0 0 16 16">
                                                                <path
                                                                    d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"></path>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="row">
                                                <div class="col-md-5">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <input class="mdl-textfield__input" type="text"
                                                               name="work_experiency_year[]"
                                                               id="work_experiency_year"
                                                               value="{{$workExperiency->year ?? ''}}">
                                                        <label class="mdl-textfield__label">Год опыта работы</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-5 ">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <input class="mdl-textfield__input" type="text"
                                                               name="work_experiency_position[]"
                                                               id="work_experiency_position"
                                                               value="{{$workExperiency->position ?? ''}}">
                                                        <label class="mdl-textfield__label">Позиция работы</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <input class="mdl-textfield__input" type="text"
                                                               name="work_experiency_place[]"
                                                               id="work_experiency_place"
                                                               value="{{$workExperiency->place ?? ''}}">
                                                        <label class="mdl-textfield__label">Место работы</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-5 ">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <input class="mdl-textfield__input" type="text"
                                                               name="work_experiency_description[]"
                                                               id="work_experiency_description"
                                                               value="{{$workExperiency->description ?? ''}}">
                                                        <label class="mdl-textfield__label">Описание работы</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 ">
                                                    <div
                                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                        <button class="btn btn-danger" type="button"
                                                                id="remove_work_experiency">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                 height="16"/>
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                 height="16"
                                                                 fill="currentColor" class="bi bi-x-lg"
                                                                 viewBox="0 0 16 16">
                                                                <path fill-rule="evenodd"
                                                                      d="M13.854 2.146a.5.5 0 0 1 0 .708l-11 11a.5.5 0 0 1-.708-.708l11-11a.5.5 0 0 1 .708 0Z"></path>
                                                                <path fill-rule="evenodd"
                                                                      d="M2.146 2.146a.5.5 0 0 0 0 .708l11 11a.5.5 0 0 0 .708-.708l-11-11a.5.5 0 0 0-.708 0Z"></path>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @empty
                                        <div class="row">
                                            <div class="col-md-5">
                                                <div
                                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                    <input class="mdl-textfield__input" type="text"
                                                           name="work_experiency_year[]"
                                                           id="work_experiency_year">
                                                    <label class="mdl-textfield__label">Год опыта работы</label>
                                                </div>
                                            </div>
                                            <div class="col-md-5 ">
                                                <div
                                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                    <input class="mdl-textfield__input" type="text"
                                                           name="work_experiency_position[]"
                                                           id="work_experiency_position">
                                                    <label class="mdl-textfield__label">Позиция работы</label>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div
                                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                    <input class="mdl-textfield__input" type="text"
                                                           name="work_experiency_place[]"
                                                           id="work_experiency_place">
                                                    <label class="mdl-textfield__label">Место работы</label>
                                                </div>
                                            </div>
                                            <div class="col-md-5 ">
                                                <div
                                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                    <input class="mdl-textfield__input" type="text"
                                                           name="work_experiency_description[]"
                                                           id="work_experiency_description">
                                                    <label class="mdl-textfield__label">Описание работы</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2 ">
                                                <div
                                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                                    <button class="btn btn-success" type="button"
                                                            id="add_work_experiency">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                             fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                                                            <path
                                                                d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforelse
                                @endif
                            </div>
                            <div class="col-lg-12 p-t-20 text-center">
                                <button type="submit"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-pink">
                                    Submit
                                </button>
                                <button type="button"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-default">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            let html = `
                       <div class="row">
                            <div class="col-md-5 p-t-20">
                                    <div
                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                        <input class="mdl-textfield__input" type="text" name="technology_name[]"
                                               id="name">
                                        <label class="mdl-textfield__label">Название технологии</label>
                                    </div>
                                </div>
                                <div class="col-md-5 p-t-20">
                                    <div
                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                        <input class="mdl-textfield__input" type="text" name="technology_level[]"
                                               id="tech_level">
                                        <label class="mdl-textfield__label">Уровень технологии</label>
                                    </div>
                                </div>
                                <div class="col-md-2 p-t-20">
                                    <div
                                        class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                        <button class="btn btn-danger" type="button" id="remove_technology">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                              <path fill-rule="evenodd" d="M13.854 2.146a.5.5 0 0 1 0 .708l-11 11a.5.5 0 0 1-.708-.708l11-11a.5.5 0 0 1 .708 0Z"></path>
                                              <path fill-rule="evenodd" d="M2.146 2.146a.5.5 0 0 0 0 .708l11 11a.5.5 0 0 0 .708-.708l-11-11a.5.5 0 0 0-.708 0Z"></path>
                                            </svg>
                                        </button>
                                    </div>
                            </div>
                       </div>
            `;
            let workHtml = `<div class="row">
                                    <div class="col-md-5">
                                        <div
                                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                            <input class="mdl-textfield__input" type="text" name="work_experiency_year[]"
                                                   id="work_experiency_year">
                                            <label class="mdl-textfield__label">Год опыта работы</label>
                                        </div>
                                    </div>
                                    <div class="col-md-5 ">
                                        <div
                                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                            <input class="mdl-textfield__input" type="text" name="work_experiency_position[]"
                                                   id="work_experiency_position">
                                            <label class="mdl-textfield__label">Позиция работы</label>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div
                                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                            <input class="mdl-textfield__input" type="text" name="work_experiency_place[]"
                                                   id="work_experiency_place">
                                            <label class="mdl-textfield__label">Место работы</label>
                                        </div>
                                    </div>
                                    <div class="col-md-5 ">
                                        <div
                                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                            <input class="mdl-textfield__input" type="text" name="work_experiency_description[]"
                                                   id="work_experiency_description">
                                            <label class="mdl-textfield__label">Описание работы</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 ">
                                        <div
                                            class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width">
                                            <button class="btn btn-danger" type="button" id="remove_work_experiency">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                              <path fill-rule="evenodd" d="M13.854 2.146a.5.5 0 0 1 0 .708l-11 11a.5.5 0 0 1-.708-.708l11-11a.5.5 0 0 1 .708 0Z"></path>
                                              <path fill-rule="evenodd" d="M2.146 2.146a.5.5 0 0 0 0 .708l11 11a.5.5 0 0 0 .708-.708l-11-11a.5.5 0 0 0-.708 0Z"></path>
                                            </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>`;

            $("#add_technology").click(function () {
                $("#technologies").append(html);
            });

            $("#technologies").on('click', '#remove_technology', function () {
                $(this).parent('div').parent('div').parent('div').remove();
            });

            $("#add_work_experiency").click(function () {
                $("#work_experiencies").append(workHtml);
            });

            $("#work_experiencies").on("click", "#remove_work_experiency", function () {
                $(this).parent('div').parent('div').parent('div').remove();
            });
        </script>
    @endpush
@stop
