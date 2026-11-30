<?php

namespace Marshmallow\PrefillerField\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Marshmallow\PrefillerField\PrefillSource;

class PrefillController extends Controller
{
    public function filler(Request $request)
    {
        if (!$request->source_value) {
            return;
        }

        // The model, the column and the attribute or method are never taken
        // from the request as plain text. They come from the encrypted token
        // that the field definition created.
        $source = PrefillSource::decrypt($request->input('source_model'));

        abort_if(is_null($source), 403);

        $model_class = $source->model;
        $prefill_with = $source->prefill_with;

        $resource = $model_class::where($source->column, $request->source_value)->first();
        if (!$resource) {
            if (method_exists($model_class, 'noPrefillerResultFound')) {
                $value = $model_class::noPrefillerResultFound($request->source_value, $prefill_with);
                return response()->json([
                    'value' => $value,
                ]);
            } else {
                return response()->json([
                    'value' => null,
                ]);
            }
        }

        $value = null;
        if ($resource) {
            if (isset($resource->getAttributes()[$prefill_with])) {
                $value = $resource->{$prefill_with};
            } elseif (method_exists($resource, $prefill_with)) {
                $value = $resource->{$prefill_with}();
            }
        }

        return response()->json([
            'value' => $value,
        ]);
    }
}
