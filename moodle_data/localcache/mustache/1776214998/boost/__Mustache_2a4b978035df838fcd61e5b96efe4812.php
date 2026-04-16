<?php

class __Mustache_2a4b978035df838fcd61e5b96efe4812 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '<table class="generaltable boxaligncenter admin_presets_applied">
';
        $buffer .= $indent . '    <caption class="accesshide">';
        $value = $this->resolveValue($context->find('caption'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</caption>
';
        $buffer .= $indent . '    <thead>
';
        $buffer .= $indent . '        <tr>
';
        $buffer .= $indent . '            <th scope="col" class="w-50">';
        $value = $context->find('str');
        $buffer .= $this->sectionBd467e81bec33ef1f4a91f4fb2e0a4cd($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th scope="col" class="w-25">';
        $value = $context->find('str');
        $buffer .= $this->section5bbeaff5da06ea69324ffb551e76d957($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th scope="col">
';
        $value = $context->find('beforeapplying');
        if (empty($value)) {
            
            $buffer .= $indent . '                    ';
            $value = $context->find('str');
            $buffer .= $this->section0ff6ef64c5f8b6d96eae1ef183b00291($context, $indent, $value);
            $buffer .= '
';
        }
        $value = $context->find('beforeapplying');
        $buffer .= $this->sectionCaa865c147c5619622d7565f30c580e7($context, $indent, $value);
        $buffer .= $indent . '            </th>
';
        $buffer .= $indent . '            <th scope="col">';
        $value = $context->find('str');
        $buffer .= $this->section2024aeb60aff1e55893a86e42d2eb163($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '        </tr>
';
        $buffer .= $indent . '    </thead>
';
        $buffer .= $indent . '    <tbody>
';
        $value = $context->find('settings');
        $buffer .= $this->sectionFcd4e3f442041621d0b6918d947a50c9($context, $indent, $value);
        $buffer .= $indent . '    </tbody>
';
        $buffer .= $indent . '</table>
';

        return $buffer;
    }

    private function sectionBd467e81bec33ef1f4a91f4fb2e0a4cd(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'settingname, tool_admin_presets';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'settingname, tool_admin_presets';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5bbeaff5da06ea69324ffb551e76d957(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'plugin';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'plugin';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0ff6ef64c5f8b6d96eae1ef183b00291(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'oldvalue, tool_admin_presets';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'oldvalue, tool_admin_presets';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section5d498447ee5a88db9a9628d948ca71d6(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'currentvalue, tool_admin_presets';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'currentvalue, tool_admin_presets';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionCaa865c147c5619622d7565f30c580e7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                    {{#str}}currentvalue, tool_admin_presets{{/str}}
                ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                    ';
                $value = $context->find('str');
                $buffer .= $this->section5d498447ee5a88db9a9628d948ca71d6($context, $indent, $value);
                $buffer .= '
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2024aeb60aff1e55893a86e42d2eb163(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'newvalue, tool_admin_presets';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'newvalue, tool_admin_presets';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionFcd4e3f442041621d0b6918d947a50c9(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <tr>
                <td>{{{visiblename}}}</td>
                <td>{{{plugin}}}</td>
                <td>{{{oldvisiblevalue}}}</td>
                <td>{{{visiblevalue}}}</td>
            </tr>
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <tr>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('visiblename'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('plugin'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('oldvisiblevalue'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('visiblevalue'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '            </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
