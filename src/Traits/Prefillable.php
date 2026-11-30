<?php

namespace Marshmallow\PrefillerField\Traits;

use Marshmallow\PrefillerField\PrefillSource;

trait Prefillable
{
    protected $prefill_source_model;

    protected $prefill_with;

    public function __construct($name, $attribute = null, $resolveCallback = null)
    {
        parent::__construct($name, $attribute, $resolveCallback);
        $this->withMeta([
            'nova_vue_compontent' => $this->nova_vue_compontent,
            'update_filled_allowed' => false,
        ]);
    }

    public function allowUpdatingFilledFields()
    {
        return $this->withMeta([
            'update_filled_allowed' => true,
        ]);
    }

    public function fieldType($type)
    {
        return $this->withMeta([
            'field_type' => $type,
        ]);
    }

    public function sourceField($source_field)
    {
        return $this->withMeta([
            'source_field' => $source_field,
        ]);
    }

    public function sourceModel($source_model)
    {
        $this->prefill_source_model = $source_model;

        return $this->withPrefillSource();
    }

    public function prefillWith($prefill_with)
    {
        $this->prefill_with = $prefill_with;

        return $this->withPrefillSource();
    }

    public function build()
    {
        return $this;
    }

    /**
     * The browser sends `source_model` back to the server when the source
     * field changes. It is sent as an encrypted token that holds both the
     * model and the attribute or method. This way a request can only use the
     * combination that is defined on this field.
     */
    protected function withPrefillSource()
    {
        if (!$this->prefill_source_model || !$this->prefill_with) {
            return $this;
        }

        return $this->withMeta([
            'source_model' => PrefillSource::encrypt($this->prefill_source_model, $this->prefill_with),
        ]);
    }
}
