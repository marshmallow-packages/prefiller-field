<?php

namespace Marshmallow\PrefillerField\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Marshmallow\PrefillerField\PrefillSource;

class PrefillController extends Controller
{
    public function filler(Request $request)
    {
        // The model and the attribute or method are never taken from the
        // request as plain text. They come from the encrypted token that the
        // field definition created.
        $source = PrefillSource::decrypt($request->input('source_model'));

        abort_if(is_null($source), 403);

        $resource = $source->model::find($request->input('source_value'));
        $prefill_with = $source->prefill_with;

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
