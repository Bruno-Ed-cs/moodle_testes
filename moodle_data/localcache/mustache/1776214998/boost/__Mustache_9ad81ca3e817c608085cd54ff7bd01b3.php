<?php

class __Mustache_9ad81ca3e817c608085cd54ff7bd01b3 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $value = $context->findDot('appliedchanges.show');
        $buffer .= $this->section586c621e2d00de8479e638a5dae3502c($context, $indent, $value);
        $value = $context->findDot('appliedchanges.show');
        if (empty($value)) {
            
            $value = $context->find('appliedchanges');
            $buffer .= $this->sectionBd52cc247661c782f54c4dbb0048b8e4($context, $indent, $value);
        }
        $value = $context->findDot('skippedchanges.show');
        $buffer .= $this->sectionD8c9a16ecb576a5a1af97a0d7bd8fe4e($context, $indent, $value);

        return $buffer;
    }

    private function sectionDbea51540f237dd626e04d3afbe64be6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        {{> core/notification_success}}
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                if ($partial = $this->mustache->loadPartial('core/notification_success')) {
                    $buffer .= $partial->renderInternal($context, $indent . '        ');
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5655a5a0591ab55427324562742c8fb3(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <h3>{{{.}}}</h3>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <h3>';
                $value = $this->resolveValue($context->last(), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</h3>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBdb7baf0420b92734c81344616b7dc46(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '{{> tool_admin_presets/local/tables/old_and_new_value_settings_table}}';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                if ($partial = $this->mustache->loadPartial('tool_admin_presets/local/tables/old_and_new_value_settings_table')) {
                    $buffer .= $partial->renderInternal($context);
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section586c621e2d00de8479e638a5dae3502c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    {{#appliedchanges.message}}
        {{> core/notification_success}}
    {{/appliedchanges.message}}

    {{#appliedchanges.heading}}
        <h3>{{{.}}}</h3>
    {{/appliedchanges.heading}}

    {{#appliedchanges}}{{> tool_admin_presets/local/tables/old_and_new_value_settings_table}}{{/appliedchanges}}
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->findDot('appliedchanges.message');
                $buffer .= $this->sectionDbea51540f237dd626e04d3afbe64be6($context, $indent, $value);
                $buffer .= $indent . '
';
                $value = $context->findDot('appliedchanges.heading');
                $buffer .= $this->section5655a5a0591ab55427324562742c8fb3($context, $indent, $value);
                $buffer .= $indent . '
';
                $buffer .= $indent . '    ';
                $value = $context->find('appliedchanges');
                $buffer .= $this->sectionBdb7baf0420b92734c81344616b7dc46($context, $indent, $value);
                $buffer .= '
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBd52cc247661c782f54c4dbb0048b8e4(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        {{> core/notification_warning}}
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                if ($partial = $this->mustache->loadPartial('core/notification_warning')) {
                    $buffer .= $partial->renderInternal($context, $indent . '        ');
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section806dcdd6d0bbdb7697f5ef44090ead38(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <h3>
            <a data-toggle="collapse" href="#collapseSkippedChanges" role="button" aria-expanded="false" aria-controls="collapseSkippedChanges">
                {{{.}}}
            </a>
        </h3>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <h3>
';
                $buffer .= $indent . '            <a data-toggle="collapse" href="#collapseSkippedChanges" role="button" aria-expanded="false" aria-controls="collapseSkippedChanges">
';
                $buffer .= $indent . '                ';
                $value = $this->resolveValue($context->last(), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $buffer .= $indent . '            </a>
';
                $buffer .= $indent . '        </h3>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionDfc11d0d9eb0c1bf68c9ff2b744683ce(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <div class="collapse" id="collapseSkippedChanges">
            {{> tool_admin_presets/local/tables/actual_value_settings_table}}
        </div>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <div class="collapse" id="collapseSkippedChanges">
';
                if ($partial = $this->mustache->loadPartial('tool_admin_presets/local/tables/actual_value_settings_table')) {
                    $buffer .= $partial->renderInternal($context, $indent . '            ');
                }
                $buffer .= $indent . '        </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD8c9a16ecb576a5a1af97a0d7bd8fe4e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    {{#skippedchanges.heading}}
        <h3>
            <a data-toggle="collapse" href="#collapseSkippedChanges" role="button" aria-expanded="false" aria-controls="collapseSkippedChanges">
                {{{.}}}
            </a>
        </h3>
    {{/skippedchanges.heading}}

    {{#skippedchanges}}
        <div class="collapse" id="collapseSkippedChanges">
            {{> tool_admin_presets/local/tables/actual_value_settings_table}}
        </div>
    {{/skippedchanges}}
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->findDot('skippedchanges.heading');
                $buffer .= $this->section806dcdd6d0bbdb7697f5ef44090ead38($context, $indent, $value);
                $buffer .= $indent . '
';
                $value = $context->find('skippedchanges');
                $buffer .= $this->sectionDfc11d0d9eb0c1bf68c9ff2b744683ce($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
