@extends('voyager::master')

@section('page_title', __('voyager::generic.viewing').' '.$dataType->getTranslatedAttribute('display_name_plural'))

@section('page_header')
<div class="container-fluid">
  <h1 class="page-title">
    <i class="{{ $dataType->icon }}"></i> {{ $dataType->getTranslatedAttribute('display_name_plural') }}
  </h1>
  <br>
  <a href="{{route('voyager.categories.initializeOrders')}}" class="btn btn-warning btn-add-new">
    <i class="voyager-plus"></i> <span>Initialiser l'ordre des catégories</span>
  </a>
  @can('add', app($dataType->model_name))

  <a href="{{route('voyager.createWithParameter', ['type' => 3])}}" class="btn btn-success btn-add-new mx-2">
    <i class="voyager-plus"></i> <span>Ajouter Catégorie</span>
  </a>
  <a href="{{route('voyager.createWithParameter', ['type' => 1])}}" class="btn btn-info btn-add-new">
    <i class="voyager-plus"></i> <span>Ajouter Sous catégorie</span>
  </a>
  <a href="{{route('voyager.createWithParameter', ['type' => 2])}}" class="btn btn-primary btn-add-new">
    <i class="voyager-plus"></i> <span>Ajouter Sous-sous catégorie "Niveau"</span>
  </a>
  @endcan
  {{-- @can('delete', app($dataType->model_name))
  @include('voyager::partials.bulk-delete')
  @endcan --}}
  @can('edit', app($dataType->model_name))
  @if(!empty($dataType->order_column) && !empty($dataType->order_display_column))
  <a href="{{ route('voyager.'.$dataType->slug.'.order') }}" class="btn btn-primary btn-add-new">
    <i class="voyager-list"></i> <span>{{ __('voyager::bread.order') }}</span>
  </a>
  @endif
  @endcan
  @can('delete', app($dataType->model_name))
  @if($usesSoftDeletes)
  <input type="checkbox" @if ($showSoftDeleted) checked @endif id="show_soft_deletes" data-toggle="toggle"
    data-on="{{ __('voyager::bread.soft_deletes_off') }}" data-off="{{ __('voyager::bread.soft_deletes_on') }}">
  @endif
  @endcan
  @foreach($actions as $action)
  @if (method_exists($action, 'massAction'))
  @include('voyager::bread.partials.actions', ['action' => $action, 'data' => null])
  @endif
  @endforeach
  @include('voyager::multilingual.language-selector')
</div>
@stop

@section('content')
<div class="page-content browse container-fluid">
  @include('voyager::alerts')
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-bordered">
        <div class="panel-body">
          @if ($isServerSide)
          <form method="get" class="form-search">
            <div id="search-input">
              <div class="col-2">
                <select id="search_key" name="key">
                  @foreach($searchNames as $key => $name)
                  <option value="{{ $key }}" @if($search->key == $key || (empty($search->key) && $key ==
                    $defaultSearchKey)) selected @endif>{{ $name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-2">
                <select id="filter" name="filter">
                  <option value="contains" @if($search->filter == "contains") selected @endif>{{
                    __('voyager::generic.contains') }}</option>
                  <option value="equals" @if($search->filter == "equals") selected @endif>=</option>
                </select>
              </div>
              <div class="input-group col-md-12">
                <input type="text" class="form-control" placeholder="{{ __('voyager::generic.search') }}" name="s"
                  value="{{ $search->value }}">
                <span class="input-group-btn">
                  <button class="btn btn-info btn-lg" type="submit">
                    <i class="voyager-search"></i>
                  </button>
                </span>
              </div>
            </div>
            @if (Request::has('sort_order') && Request::has('order_by'))
            <input type="hidden" name="sort_order" value="{{ Request::get('sort_order') }}">
            <input type="hidden" name="order_by" value="{{ Request::get('order_by') }}">
            @endif
          </form>
          @endif
          <div class="table-responsive">

            <table id="" class="table">

              <thead>
                <tr>
                  {{-- @if($showCheckboxColumn)
                  <th class="dt-not-orderable">
                    <input type="checkbox" class="select_all">
                  </th>
                  @endif --}}
                  <th>Nom</th>
                  <th>Niveau de l'arborescence</th>
                  <th>Element ancêtre</th>
                  <th>Element parent</th>
                  <th>Ordre</th>
                  @foreach($dataType->browseRows as $row)
                  <th>
                    @if ($isServerSide && in_array($row->field, $sortableColumns))
                    <a href="{{ $row->sortByUrl($orderBy, $sortOrder) }}">
                      @endif
                      {{ $row->getTranslatedAttribute('display_name') }}
                      @if ($isServerSide)
                      @if ($row->isCurrentSortField($orderBy))
                      @if ($sortOrder == 'asc')
                      <i class="voyager-angle-up pull-right"></i>
                      @else
                      <i class="voyager-angle-down pull-right"></i>
                      @endif
                      @endif
                    </a>
                    @endif
                  </th>
                  @endforeach
                  <th class="actions text-right dt-not-orderable">{{ __('voyager::generic.actions') }}</th>
                </tr>
              </thead>

              @php
              $dataTypeContent = $dataTypeContent->sortBy('order');
              $i=0;
              @endphp
              @foreach($dataTypeContent as $data)
              @php
              $i++;
              @endphp
              <tbody x-data="{open{{$data->id}} : false}">
                <tr class="bg-slate-400 text-xl">
                  {{-- @if($showCheckboxColumn)
                  <td>
                    <input type="checkbox" name="row_id" id="checkbox_{{ $data->getKey() }}"
                      value="{{ $data->getKey() }}">
                  </td>
                  @endif --}}
                  <td class="text-gray-800 min-w-full">
                    <span class="font-bold uppercase">
                      {{ $data['name'] }}
                    </span>
                    @if($data->children->count() > 0 )
                    <span
                      class="voyager-double-down bg-white mx-1 p-1 rounded-sm cursor-pointer hover:bg-purple-700 hover:text-white"
                      x-on:click="open{{$data->id}} = ! open{{$data->id}}">
                    </span>
                    @endif
                  </td>
                  <td class="text-black">
                    <span class="label label-success">Catégorie</span>
                  </td>
                  <td class="text-black">
                    <span class="label label-warning">Aucune</span>
                  </td>
                  <td class="text-black">
                    <span class="label label-warning">Aucune</span>
                  </td>
                  <td class="text-black">
                    {{$i}}
                  </td>
                  @foreach($dataType->browseRows as $row)
                  @php
                  if ($data->{$row->field.'_browse'}) {
                  $data->{$row->field} = $data->{$row->field.'_browse'};
                  }
                  @endphp
                  <td class="text-black">
                    @if (isset($row->details->view_browse))
                    @include($row->details->view_browse, ['row' => $row, 'dataType' => $dataType, 'dataTypeContent' =>
                    $dataTypeContent, 'content' => $data->{$row->field}, 'view' => 'browse', 'options' =>
                    $row->details])
                    @elseif (isset($row->details->view))
                    @include($row->details->view, ['row' => $row, 'dataType' => $dataType, 'dataTypeContent' =>
                    $dataTypeContent, 'content' => $data->{$row->field}, 'action' => 'browse', 'view' => 'browse',
                    'options' => $row->details])
                    @elseif($row->type == 'image')
                    <img
                      src="@if( !filter_var($data->{$row->field}, FILTER_VALIDATE_URL)){{ Voyager::image( $data->{$row->field} ) }}@else{{ $data->{$row->field} }}@endif"
                      style="width:100px">
                    @elseif($row->type == 'relationship')
                    @include('voyager::formfields.relationship', ['view' => 'browse','options' => $row->details])
                    @elseif($row->type == 'select_multiple')
                    @if(property_exists($row->details, 'relationship'))

                    @foreach($data->{$row->field} as $item)
                    {{ $item->{$row->field} }}
                    @endforeach

                    @elseif(property_exists($row->details, 'options'))
                    @if (!empty(json_decode($data->{$row->field})))
                    @foreach(json_decode($data->{$row->field}) as $item)
                    @if (@$row->details->options->{$item})
                    {{ $row->details->options->{$item} . (!$loop->last ? ', ' : '') }}
                    @endif
                    @endforeach
                    @else
                    {{ __('voyager::generic.none') }}
                    @endif
                    @endif

                    @elseif($row->type == 'multiple_checkbox' && property_exists($row->details, 'options'))
                    @if (@count(json_decode($data->{$row->field}, true)) > 0)
                    @foreach(json_decode($data->{$row->field}) as $item)
                    @if (@$row->details->options->{$item})
                    {{ $row->details->options->{$item} . (!$loop->last ? ', ' : '') }}
                    @endif
                    @endforeach
                    @else
                    {{ __('voyager::generic.none') }}
                    @endif

                    @elseif(($row->type == 'select_dropdown' || $row->type == 'radio_btn') &&
                    property_exists($row->details, 'options'))

                    {!! $row->details->options->{$data->{$row->field}} ?? '' !!}

                    @elseif($row->type == 'date' || $row->type == 'timestamp')
                    @if ( property_exists($row->details, 'format') && !is_null($data->{$row->field}) )
                    {{ \Carbon\Carbon::parse($data->{$row->field})->formatLocalized($row->details->format) }}
                    @else
                    {{ $data->{$row->field} }}
                    @endif
                    @elseif($row->type == 'checkbox')
                    @if(property_exists($row->details, 'on') && property_exists($row->details, 'off'))
                    @if($data->{$row->field})
                    <span class="label label-info">{{ $row->details->on }}</span>
                    @else
                    <span class="label label-primary">{{ $row->details->off }}</span>
                    @endif
                    @else
                    {{ $data->{$row->field} }}
                    @endif
                    @elseif($row->type == 'color')
                    <span class="badge badge-lg" style="background-color: {{ $data->{$row->field} }}">{{
                      $data->{$row->field} }}</span>
                    @elseif($row->type == 'text')
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    <div>{{ mb_strlen( $data->{$row->field} ) > 200 ? mb_substr($data->{$row->field}, 0, 200) . ' ...' :
                      $data->{$row->field} }}</div>
                    @elseif($row->type == 'text_area')
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    <div>{{ mb_strlen( $data->{$row->field} ) > 200 ? mb_substr($data->{$row->field}, 0, 200) . ' ...' :
                      $data->{$row->field} }}</div>
                    @elseif($row->type == 'file' && !empty($data->{$row->field}) )
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    @if(json_decode($data->{$row->field}) !== null)
                    @foreach(json_decode($data->{$row->field}) as $file)
                    <a href="{{ Storage::disk(config('voyager.storage.disk'))->url($file->download_link) ?: '' }}"
                      target="_blank">
                      {{ $file->original_name ?: '' }}
                    </a>
                    <br />
                    @endforeach
                    @else
                    <a href="{{ Storage::disk(config('voyager.storage.disk'))->url($data->{$row->field}) }}"
                      target="_blank">
                      {{ __('voyager::generic.download') }}
                    </a>
                    @endif
                    @elseif($row->type == 'rich_text_box')
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    <div>{{ mb_strlen( strip_tags($data->{$row->field}, '<b><i><u>') ) > 200 ?
                            mb_substr(strip_tags($data->{$row->field}, '<b><i><u>'), 0, 200) . ' ...' :
                                  strip_tags($data->{$row->field}, '<b><i><u>') }}</div>
                    @elseif($row->type == 'coordinates')
                    @include('voyager::partials.coordinates-static-image')
                    @elseif($row->type == 'multiple_images')
                    @php $images = json_decode($data->{$row->field}); @endphp
                    @if($images)
                    @php $images = array_slice($images, 0, 3); @endphp
                    @foreach($images as $image)
                    <img
                      src="@if( !filter_var($image, FILTER_VALIDATE_URL)){{ Voyager::image( $image ) }}@else{{ $image }}@endif"
                      style="width:50px">
                    @endforeach
                    @endif
                    @elseif($row->type == 'media_picker')
                    @php
                    if (is_array($data->{$row->field})) {
                    $files = $data->{$row->field};
                    } else {
                    $files = json_decode($data->{$row->field});
                    }
                    @endphp
                    @if ($files)
                    @if (property_exists($row->details, 'show_as_images') && $row->details->show_as_images)
                    @foreach (array_slice($files, 0, 3) as $file)
                    <img
                      src="@if( !filter_var($file, FILTER_VALIDATE_URL)){{ Voyager::image( $file ) }}@else{{ $file }}@endif"
                      style="width:50px">
                    @endforeach
                    @else
                    <ul>
                      @foreach (array_slice($files, 0, 3) as $file)
                      <li>{{ $file }}</li>
                      @endforeach
                    </ul>
                    @endif
                    @if (count($files) > 3)
                    {{ __('voyager::media.files_more', ['count' => (count($files) - 3)]) }}
                    @endif
                    @elseif (is_array($files) && count($files) == 0)
                    {{ trans_choice('voyager::media.files', 0) }}
                    @elseif ($data->{$row->field} != '')
                    @if (property_exists($row->details, 'show_as_images') && $row->details->show_as_images)
                    <img
                      src="@if( !filter_var($data->{$row->field}, FILTER_VALIDATE_URL)){{ Voyager::image( $data->{$row->field} ) }}@else{{ $data->{$row->field} }}@endif"
                      style="width:50px">
                    @else
                    {{ $data->{$row->field} }}
                    @endif
                    @else
                    {{ trans_choice('voyager::media.files', 0) }}
                    @endif
                    @else
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    <span>{{ $data->{$row->field} }}</span>
                    @endif
                  </td>
                  @endforeach
                  <td class="no-sort no-click bread-actions">
                    @foreach($actions as $action)
                    @if (!method_exists($action, 'massAction'))
                    @include('voyager::bread.partials.actions', ['action' => $action])
                    @endif
                    @endforeach
                  </td>
                </tr>
                @if($allCategories->count() >0)
                @php
                $j=0;
                @endphp
                @foreach ($allCategories as $subData)

                @if ($subData->parent_id == $data->id)
                @php
                $j++;
                @endphp
                {{-- Sub Category --}}
                <tr class="bg-slate-300 text-lg" x-show="open{{$data->id}}">
                  {{-- @if($showCheckboxColumn)
                  <td>
                    <input type="checkbox" name="row_id" id="checkbox_{{ $subData->getKey() }}"
                      value="{{ $subData->getKey() }}">
                  </td>
                  @endif --}}
                  <td class="text-black w-80">
                    <span>{{ $subData['name'] }}</span>
                    @if($subData->children->count() > 0 )
                    <span
                      class="voyager-sort-desc bg-white mx-1 p-1 rounded-sm cursor-pointer hover:bg-purple-700 hover:text-white"
                      x-on:click="sub{{$subData->id}} = ! sub{{$subData->id}}">
                    </span>
                    @endif
                  </td>
                  <td class="text-black ">
                    <span class="label label-info">Sous catégorie</span>
                  </td>
                  <td class="text-black">
                    <span class="label label-warning">Aucune</span>
                  </td>
                  <td class="text-black">{{ $data->name }}</td>
                  <td class="text-black">{{ $j }}</td>
                  @foreach($dataType->browseRows as $row)
                  @php
                  if ($subData->{$row->field.'_browse'}) {
                  $subData->{$row->field} = $subData->{$row->field.'_browse'};
                  }
                  @endphp
                  <td class="text-black">
                    @if (isset($row->details->view_browse))
                    @include($row->details->view_browse, ['row' => $row, 'dataType' => $dataType, 'dataTypeContent' =>
                    $dataTypeContent, 'content' => $subData->{$row->field}, 'view' => 'browse', 'options' =>
                    $row->details])
                    @elseif (isset($row->details->view))
                    @include($row->details->view, ['row' => $row, 'dataType' => $dataType, 'dataTypeContent' =>
                    $dataTypeContent, 'content' => $subData->{$row->field}, 'action' => 'browse', 'view' => 'browse',
                    'options' => $row->details])
                    @elseif($row->type == 'image')
                    <img
                      src="@if( !filter_var($subData->{$row->field}, FILTER_VALIDATE_URL)){{ Voyager::image( $subData->{$row->field} ) }}@else{{ $subData->{$row->field} }}@endif"
                      style="width:100px">
                    @elseif($row->type == 'relationship')
                    @include('voyager::formfields.relationship', ['view' => 'browse','options' => $row->details])
                    @elseif($row->type == 'select_multiple')
                    @if(property_exists($row->details, 'relationship'))

                    @foreach($subData->{$row->field} as $item)
                    {{ $item->{$row->field} }}
                    @endforeach

                    @elseif(property_exists($row->details, 'options'))
                    @if (!empty(json_decode($subData->{$row->field})))
                    @foreach(json_decode($subData->{$row->field}) as $item)
                    @if (@$row->details->options->{$item})
                    {{ $row->details->options->{$item} . (!$loop->last ? ', ' : '') }}
                    @endif
                    @endforeach
                    @else
                    {{ __('voyager::generic.none') }}
                    @endif
                    @endif

                    @elseif($row->type == 'multiple_checkbox' && property_exists($row->details, 'options'))
                    @if (@count(json_decode($subData->{$row->field}, true)) > 0)
                    @foreach(json_decode($subData->{$row->field}) as $item)
                    @if (@$row->details->options->{$item})
                    {{ $row->details->options->{$item} . (!$loop->last ? ', ' : '') }}
                    @endif
                    @endforeach
                    @else
                    {{ __('voyager::generic.none') }}
                    @endif

                    @elseif(($row->type == 'select_dropdown' || $row->type == 'radio_btn') &&
                    property_exists($row->details, 'options'))

                    {!! $row->details->options->{$subData->{$row->field}} ?? '' !!}

                    @elseif($row->type == 'date' || $row->type == 'timestamp')
                    @if ( property_exists($row->details, 'format') && !is_null($subData->{$row->field}) )
                    {{ \Carbon\Carbon::parse($subData->{$row->field})->formatLocalized($row->details->format) }}
                    @else
                    {{ $subData->{$row->field} }}
                    @endif
                    @elseif($row->type == 'checkbox')
                    @if(property_exists($row->details, 'on') && property_exists($row->details, 'off'))
                    @if($subData->{$row->field})
                    <span class="label label-info">{{ $row->details->on }}</span>
                    @else
                    <span class="label label-primary">{{ $row->details->off }}</span>
                    @endif
                    @else
                    {{ $subData->{$row->field} }}
                    @endif
                    @elseif($row->type == 'color')
                    <span class="badge badge-lg" style="background-color: {{ $subData->{$row->field} }}">{{
                      $subData->{$row->field} }}</span>
                    @elseif($row->type == 'text')
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    <div>{{ mb_strlen( $subData->{$row->field} ) > 200 ? mb_substr($subData->{$row->field}, 0, 200) . '
                      ...' :
                      $subData->{$row->field} }}</div>
                    @elseif($row->type == 'text_area')
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    <div>{{ mb_strlen( $subData->{$row->field} ) > 200 ? mb_substr($subData->{$row->field}, 0, 200) . '
                      ...' :
                      $subData->{$row->field} }}</div>
                    @elseif($row->type == 'file' && !empty($subData->{$row->field}) )
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    @if(json_decode($subData->{$row->field}) !== null)
                    @foreach(json_decode($subData->{$row->field}) as $file)
                    <a href="{{ Storage::disk(config('voyager.storage.disk'))->url($file->download_link) ?: '' }}"
                      target="_blank">
                      {{ $file->original_name ?: '' }}
                    </a>
                    <br />
                    @endforeach
                    @else
                    <a href="{{ Storage::disk(config('voyager.storage.disk'))->url($subData->{$row->field}) }}"
                      target="_blank">
                      {{ __('voyager::generic.download') }}
                    </a>
                    @endif
                    @elseif($row->type == 'rich_text_box')
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    <div>{{ mb_strlen( strip_tags($subData->{$row->field}, '<b><i><u>') ) > 200 ?
                            mb_substr(strip_tags($subData->{$row->field}, '<b><i><u>'), 0, 200) . ' ...' :
                                  strip_tags($subData->{$row->field}, '<b><i><u>') }}</div>
                    @elseif($row->type == 'coordinates')
                    @include('voyager::partials.coordinates-static-image')
                    @elseif($row->type == 'multiple_images')
                    @php $images = json_decode($subData->{$row->field}); @endphp
                    @if($images)
                    @php $images = array_slice($images, 0, 3); @endphp
                    @foreach($images as $image)
                    <img
                      src="@if( !filter_var($image, FILTER_VALIDATE_URL)){{ Voyager::image( $image ) }}@else{{ $image }}@endif"
                      style="width:50px">
                    @endforeach
                    @endif
                    @elseif($row->type == 'media_picker')
                    @php
                    if (is_array($subData->{$row->field})) {
                    $files = $subData->{$row->field};
                    } else {
                    $files = json_decode($subData->{$row->field});
                    }
                    @endphp
                    @if ($files)
                    @if (property_exists($row->details, 'show_as_images') && $row->details->show_as_images)
                    @foreach (array_slice($files, 0, 3) as $file)
                    <img
                      src="@if( !filter_var($file, FILTER_VALIDATE_URL)){{ Voyager::image( $file ) }}@else{{ $file }}@endif"
                      style="width:50px">
                    @endforeach
                    @else
                    <ul>
                      @foreach (array_slice($files, 0, 3) as $file)
                      <li>{{ $file }}</li>
                      @endforeach
                    </ul>
                    @endif
                    @if (count($files) > 3)
                    {{ __('voyager::media.files_more', ['count' => (count($files) - 3)]) }}
                    @endif
                    @elseif (is_array($files) && count($files) == 0)
                    {{ trans_choice('voyager::media.files', 0) }}
                    @elseif ($subData->{$row->field} != '')
                    @if (property_exists($row->details, 'show_as_images') && $row->details->show_as_images)
                    <img
                      src="@if( !filter_var($subData->{$row->field}, FILTER_VALIDATE_URL)){{ Voyager::image( $subData->{$row->field} ) }}@else{{ $subData->{$row->field} }}@endif"
                      style="width:50px">
                    @else
                    {{ $subData->{$row->field} }}
                    @endif
                    @else
                    {{ trans_choice('voyager::media.files', 0) }}
                    @endif
                    @else
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    <span>{{ $subData->{$row->field} }}</span>
                    @endif
                  </td>
                  @endforeach
                  <td class="no-sort no-click bread-actions">
                    <a href="javascript:;" title="Supprimer" class="btn btn-sm btn-danger pull-right delete"
                      data-id="{{$subData['id']}}" id="delete-{{$subData['id']}}">
                      <i class="voyager-trash"></i> <span class="hidden-xs hidden-sm">Supprimer</span>
                    </a>
                    <a href="/admin/categories/{{$subData['id']}}/edit" title="Editer"
                      class="btn btn-sm btn-primary pull-right edit">
                      <i class="voyager-edit"></i> <span class="hidden-xs hidden-sm">Editer</span>
                    </a>
                    <a href="/admin/categories/{{$subData['id']}}" title="Vue"
                      class="btn btn-sm btn-warning pull-right view">
                      <i class="voyager-eye"></i> <span class="hidden-xs hidden-sm">Vue</span>
                    </a>
                  </td>
                </tr>
                {{-- Sub Category --}}
                @php
                $k=0;
                @endphp
                @foreach ($allCategories as $subSubData)
                @if ($subSubData->parent_id == $subData->id)
                @php
                $k++;
                @endphp
                {{-- Sub Sub Category --}}
                <tr class="bg-slate-100 text-base" x-show="open{{$data->id}}">
                  {{-- @if($showCheckboxColumn)

                  <td>
                    <input type="checkbox" name="row_id" id="checkbox_{{ $subSubData->getKey() }}"
                      value="{{ $subSubData->getKey() }}">
                  </td>
                  @endif --}}
                  <td class="text-black">{{ $subSubData['name'] }}</td>
                  <td class="text-black">
                    <span class="label label-primary"> Sous catégorie "niveau"</span>
                  </td>
                  <td class="text-black">{{ $data->name }}</td>
                  <td class="text-black">{{ $subData->name }}</td>
                  <td class="text-black">{{ $k }}</td>
                  @foreach($dataType->browseRows as $row)
                  @php
                  if ($subSubData->{$row->field.'_browse'}) {
                  $subSubData->{$row->field} = $subSubData->{$row->field.'_browse'};
                  }
                  @endphp
                  <td class="text-black">
                    @if (isset($row->details->view_browse))
                    @include($row->details->view_browse, ['row' => $row, 'dataType' => $dataType, 'dataTypeContent' =>
                    $dataTypeContent, 'content' => $subSubData->{$row->field}, 'view' => 'browse', 'options' =>
                    $row->details])
                    @elseif (isset($row->details->view))
                    @include($row->details->view, ['row' => $row, 'dataType' => $dataType, 'dataTypeContent' =>
                    $dataTypeContent, 'content' => $subSubData->{$row->field}, 'action' => 'browse', 'view' => 'browse',
                    'options' => $row->details])
                    @elseif($row->type == 'image')
                    <img
                      src="@if( !filter_var($subSubData->{$row->field}, FILTER_VALIDATE_URL)){{ Voyager::image( $subSubData->{$row->field} ) }}@else{{ $subSubData->{$row->field} }}@endif"
                      style="width:100px">
                    @elseif($row->type == 'relationship')
                    @include('voyager::formfields.relationship', ['view' => 'browse','options' => $row->details])
                    @elseif($row->type == 'select_multiple')
                    @if(property_exists($row->details, 'relationship'))

                    @foreach($subSubData->{$row->field} as $item)
                    {{ $item->{$row->field} }}
                    @endforeach

                    @elseif(property_exists($row->details, 'options'))
                    @if (!empty(json_decode($subSubData->{$row->field})))
                    @foreach(json_decode($subSubData->{$row->field}) as $item)
                    @if (@$row->details->options->{$item})
                    {{ $row->details->options->{$item} . (!$loop->last ? ', ' : '') }}
                    @endif
                    @endforeach
                    @else
                    {{ __('voyager::generic.none') }}
                    @endif
                    @endif

                    @elseif($row->type == 'multiple_checkbox' && property_exists($row->details, 'options'))
                    @if (@count(json_decode($subSubData->{$row->field}, true)) > 0)
                    @foreach(json_decode($subSubData->{$row->field}) as $item)
                    @if (@$row->details->options->{$item})
                    {{ $row->details->options->{$item} . (!$loop->last ? ', ' : '') }}
                    @endif
                    @endforeach
                    @else
                    {{ __('voyager::generic.none') }}
                    @endif

                    @elseif(($row->type == 'select_dropdown' || $row->type == 'radio_btn') &&
                    property_exists($row->details, 'options'))

                    {!! $row->details->options->{$subSubData->{$row->field}} ?? '' !!}

                    @elseif($row->type == 'date' || $row->type == 'timestamp')
                    @if ( property_exists($row->details, 'format') && !is_null($subSubData->{$row->field}) )
                    {{ \Carbon\Carbon::parse($subSubData->{$row->field})->formatLocalized($row->details->format) }}
                    @else
                    {{ $subSubData->{$row->field} }}
                    @endif
                    @elseif($row->type == 'checkbox')
                    @if(property_exists($row->details, 'on') && property_exists($row->details, 'off'))
                    @if($subSubData->{$row->field})
                    <span class="label label-info">{{ $row->details->on }}</span>
                    @else
                    <span class="label label-primary">{{ $row->details->off }}</span>
                    @endif
                    @else
                    {{ $subSubData->{$row->field} }}
                    @endif
                    @elseif($row->type == 'color')
                    <span class="badge badge-lg" style="background-color: {{ $subSubData->{$row->field} }}">{{
                      $subSubData->{$row->field} }}</span>
                    @elseif($row->type == 'text')
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    <div>{{ mb_strlen( $subSubData->{$row->field} ) > 200 ? mb_substr($subSubData->{$row->field}, 0,
                      200) . '
                      ...' :
                      $subSubData->{$row->field} }}</div>
                    @elseif($row->type == 'text_area')
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    <div>{{ mb_strlen( $subSubData->{$row->field} ) > 200 ? mb_substr($subSubData->{$row->field}, 0,
                      200) . '
                      ...' :
                      $subSubData->{$row->field} }}</div>
                    @elseif($row->type == 'file' && !empty($subSubData->{$row->field}) )
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    @if(json_decode($subSubData->{$row->field}) !== null)
                    @foreach(json_decode($subSubData->{$row->field}) as $file)
                    <a href="{{ Storage::disk(config('voyager.storage.disk'))->url($file->download_link) ?: '' }}"
                      target="_blank">
                      {{ $file->original_name ?: '' }}
                    </a>
                    <br />
                    @endforeach
                    @else
                    <a href="{{ Storage::disk(config('voyager.storage.disk'))->url($subSubData->{$row->field}) }}"
                      target="_blank">
                      {{ __('voyager::generic.download') }}
                    </a>
                    @endif
                    @elseif($row->type == 'rich_text_box')
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    <div>{{ mb_strlen( strip_tags($subSubData->{$row->field}, '<b><i><u>') ) > 200 ?
                            mb_substr(strip_tags($subSubData->{$row->field}, '<b><i><u>'), 0, 200) . ' ...' :
                                  strip_tags($subSubData->{$row->field}, '<b><i><u>') }}</div>
                    @elseif($row->type == 'coordinates')
                    @include('voyager::partials.coordinates-static-image')
                    @elseif($row->type == 'multiple_images')
                    @php $images = json_decode($subSubData->{$row->field}); @endphp
                    @if($images)
                    @php $images = array_slice($images, 0, 3); @endphp
                    @foreach($images as $image)
                    <img
                      src="@if( !filter_var($image, FILTER_VALIDATE_URL)){{ Voyager::image( $image ) }}@else{{ $image }}@endif"
                      style="width:50px">
                    @endforeach
                    @endif
                    @elseif($row->type == 'media_picker')
                    @php
                    if (is_array($subSubData->{$row->field})) {
                    $files = $subSubData->{$row->field};
                    } else {
                    $files = json_decode($subSubData->{$row->field});
                    }
                    @endphp
                    @if ($files)
                    @if (property_exists($row->details, 'show_as_images') && $row->details->show_as_images)
                    @foreach (array_slice($files, 0, 3) as $file)
                    <img
                      src="@if( !filter_var($file, FILTER_VALIDATE_URL)){{ Voyager::image( $file ) }}@else{{ $file }}@endif"
                      style="width:50px">
                    @endforeach
                    @else
                    <ul>
                      @foreach (array_slice($files, 0, 3) as $file)
                      <li>{{ $file }}</li>
                      @endforeach
                    </ul>
                    @endif
                    @if (count($files) > 3)
                    {{ __('voyager::media.files_more', ['count' => (count($files) - 3)]) }}
                    @endif
                    @elseif (is_array($files) && count($files) == 0)
                    {{ trans_choice('voyager::media.files', 0) }}
                    @elseif ($subSubData->{$row->field} != '')
                    @if (property_exists($row->details, 'show_as_images') && $row->details->show_as_images)
                    <img
                      src="@if( !filter_var($subSubData->{$row->field}, FILTER_VALIDATE_URL)){{ Voyager::image( $subSubData->{$row->field} ) }}@else{{ $subSubData->{$row->field} }}@endif"
                      style="width:50px">
                    @else
                    {{ $subSubData->{$row->field} }}
                    @endif
                    @else
                    {{ trans_choice('voyager::media.files', 0) }}
                    @endif
                    @else
                    @include('voyager::multilingual.input-hidden-bread-browse')
                    <span>{{ $subSubData->{$row->field} }}</span>
                    @endif
                  </td>
                  @endforeach
                  <td class="no-sort no-click bread-actions">
                    <a href="javascript:;" title="Supprimer" class="btn btn-sm btn-danger pull-right delete"
                      data-id="{{$subSubData['id']}}" id="delete-{{$subSubData['id']}}">
                      <i class="voyager-trash"></i> <span class="hidden-xs hidden-sm">Supprimer</span>
                    </a>
                    <a href="/admin/categories/{{$subSubData['id']}}/edit" title="Editer"
                      class="btn btn-sm btn-primary pull-right edit">
                      <i class="voyager-edit"></i> <span class="hidden-xs hidden-sm">Editer</span>
                    </a>
                    <a href="/admin/categories/{{$subSubData['id']}}" title="Vue"
                      class="btn btn-sm btn-warning pull-right view">
                      <i class="voyager-eye"></i> <span class="hidden-xs hidden-sm">Vue</span>
                    </a>
                  </td>
                </tr>
                {{-- Sub Sub Category --}}
                @endif
                @endforeach

                @endif

                @endforeach
                @endif
              </tbody>
              @endforeach

            </table>
          </div>
          @if ($isServerSide)
          <div class="pull-left">
            <div role="status" class="show-res" aria-live="polite">{{ trans_choice(
              'voyager::generic.showing_entries', $dataTypeContent->total(), [
              'from' => $dataTypeContent->firstItem(),
              'to' => $dataTypeContent->lastItem(),
              'all' => $dataTypeContent->total()
              ]) }}</div>
          </div>
          <div class="pull-right">
            {{ $dataTypeContent->appends([
            's' => $search->value,
            'filter' => $search->filter,
            'key' => $search->key,
            'order_by' => $orderBy,
            'sort_order' => $sortOrder,
            'showSoftDeleted' => $showSoftDeleted,
            ])->links() }}
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Single delete modal --}}
<div class="modal modal-danger fade" tabindex="-1" id="delete_modal" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="{{ __('voyager::generic.close') }}"><span
            aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><i class="voyager-trash"></i> {{ __('voyager::generic.delete_question') }} {{
          strtolower($dataType->getTranslatedAttribute('display_name_singular')) }}?</h4>
      </div>
      <div class="modal-footer">
        <form action="#" id="delete_form" method="POST">
          {{ method_field('DELETE') }}
          {{ csrf_field() }}
          <input type="submit" class="btn btn-danger pull-right delete-confirm"
            value="{{ __('voyager::generic.delete_confirm') }}">
        </form>
        <button type="button" class="btn btn-default pull-right" data-dismiss="modal">{{ __('voyager::generic.cancel')
          }}</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
@stop

@section('css')
@if(!$dataType->server_side && config('dashboard.data_tables.responsive'))
<link rel="stylesheet" href="{{ voyager_asset('lib/css/responsive.dataTables.min.css') }}">
@endif
@stop

@section('javascript')
<!-- DataTables -->
@if(!$dataType->server_side && config('dashboard.data_tables.responsive'))
<script src="{{ voyager_asset('lib/js/dataTables.responsive.min.js') }}"></script>
@endif
<script>
  $(document).ready(function () {
            @if (!$dataType->server_side)
                var table = $('#dataTable').DataTable({!! json_encode(
                    array_merge([
                        "order" => $orderColumn,
                        "language" => __('voyager::datatable'),
                        "columnDefs" => [
                            ['targets' => 'dt-not-orderable', 'searchable' =>  false, 'orderable' => false],
                        ],
                    ],
                    config('voyager.dashboard.data_tables', []))
                , true) !!});
            @else
                $('#search-input select').select2({
                    minimumResultsForSearch: Infinity
                });
            @endif

            @if ($isModelTranslatable)
                $('.side-body').multilingual();
                //Reinitialise the multilingual features when they change tab
                $('#dataTable').on('draw.dt', function(){
                    $('.side-body').data('multilingual').init();
                })
            @endif
            $('.select_all').on('click', function(e) {
                $('input[name="row_id"]').prop('checked', $(this).prop('checked')).trigger('change');
            });
        });


        var deleteFormAction;
        $('td').on('click', '.delete', function (e) {
            $('#delete_form')[0].action = '{{ route('voyager.'.$dataType->slug.'.destroy', '__id') }}'.replace('__id', $(this).data('id'));
            $('#delete_modal').modal('show');
        });

        @if($usesSoftDeletes)
            @php
                $params = [
                    's' => $search->value,
                    'filter' => $search->filter,
                    'key' => $search->key,
                    'order_by' => $orderBy,
                    'sort_order' => $sortOrder,
                ];
            @endphp
            $(function() {
                $('#show_soft_deletes').change(function() {
                    if ($(this).prop('checked')) {
                        $('#dataTable').before('<a id="redir" href="{{ (route('voyager.'.$dataType->slug.'.index', array_merge($params, ['showSoftDeleted' => 1]), true)) }}"></a>');
                    }else{
                        $('#dataTable').before('<a id="redir" href="{{ (route('voyager.'.$dataType->slug.'.index', array_merge($params, ['showSoftDeleted' => 0]), true)) }}"></a>');
                    }

                    $('#redir')[0].click();
                })
            })
        @endif
        $('input[name="row_id"]').on('change', function () {
            var ids = [];
            $('input[name="row_id"]').each(function() {
                if ($(this).is(':checked')) {
                    ids.push($(this).val());
                }
            });
            $('.selected_ids').val(ids);
        });
</script>
@stop