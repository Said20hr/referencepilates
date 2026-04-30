<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use TCG\Voyager\Events\BreadDataDeleted;
use TCG\Voyager\Facades\Voyager;
use TCG\Voyager\Http\Controllers\VoyagerBaseController;
use App\Mail\AdminAnswer;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use TCG\Voyager\Database\Schema\SchemaManager;
use TCG\Voyager\Events\BreadDataAdded;
use TCG\Voyager\Events\BreadDataRestored;
use TCG\Voyager\Events\BreadDataUpdated;
use TCG\Voyager\Events\BreadImagesDeleted;
use TCG\Voyager\Http\Controllers\Traits\BreadRelationshipParser;

class ContactController extends VoyagerBaseController
{
   // POST BR(E)AD
   public function update(Request $request, $id)
   {
       $slug = $this->getSlug($request);

       $dataType = Voyager::model('DataType')->where('slug', '=', $slug)->first();

       // Compatibility with Model binding.
       $id = $id instanceof \Illuminate\Database\Eloquent\Model ? $id->{$id->getKeyName()} : $id;

       $model = app($dataType->model_name);
       $query = $model->query();
       if ($dataType->scope && $dataType->scope != '' && method_exists($model, 'scope'.ucfirst($dataType->scope))) {
           $query = $query->{$dataType->scope}();
       }
       if ($model && in_array(SoftDeletes::class, class_uses_recursive($model))) {
           $query = $query->withTrashed();
       }

       $data = $query->findOrFail($id);

       // Check permission
       $this->authorize('edit', $data);

       // Validate fields with ajax
       $val = $this->validateBread($request->all(), $dataType->editRows, $dataType->name, $id)->validate();

       // Get fields with images to remove before updating and make a copy of $data
       $to_remove = $dataType->editRows->where('type', 'image')
           ->filter(function ($item, $key) use ($request) {
               return $request->hasFile($item->field);
           });
       $original_data = clone($data);

       $this->insertUpdateData($request, $slug, $dataType->editRows, $data);

       // Delete Images
       $this->deleteBreadImages($original_data, $to_remove);

       event(new BreadDataUpdated($dataType, $data));

       if (auth()->user()->can('browse', app($dataType->model_name))) {
           $redirect = redirect()->route("voyager.{$dataType->slug}.index");

           if(!empty($request->answer)){
            $email= User::where('id',$request->user_id)->select('email')->get();
            $mailInfo = [
                'email' =>   $email,
            ];
            Mail::to( $email)->send(new AdminAnswer($mailInfo));

           }



       } else {
           $redirect = redirect()->back();
       }

       return $redirect->with([
           'message'    => __('voyager::generic.successfully_updated')." {$dataType->getTranslatedAttribute('display_name_singular')}",
           'alert-type' => 'success',
       ]);
   }
}
