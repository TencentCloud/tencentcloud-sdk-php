<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 云资源检测规则阈值表单
 *
 * @method string getKey() 获取<p>参数名</p>
 * @method void setKey(string $Key) 设置<p>参数名</p>
 * @method string getType() 获取<p>值类型</p>
 * @method void setType(string $Type) 设置<p>值类型</p>
 * @method string getInputType() 获取<p>控件类型</p>
 * @method void setInputType(string $InputType) 设置<p>控件类型</p>
 * @method string getLabel() 获取<p>阈值名称</p>
 * @method void setLabel(string $Label) 设置<p>阈值名称</p>
 * @method string getDescription() 获取<p>阈值说明</p>
 * @method void setDescription(string $Description) 设置<p>阈值说明</p>
 * @method string getDefaultValue() 获取<p>默认值</p>
 * @method void setDefaultValue(string $DefaultValue) 设置<p>默认值</p>
 * @method array getSelectOption() 获取<p>可选项</p>
 * @method void setSelectOption(array $SelectOption) 设置<p>可选项</p>
 * @method string getRule() 获取<p>格式校验器名</p>
 * @method void setRule(string $Rule) 设置<p>格式校验器名</p>
 * @method integer getMin() 获取<p>最小值</p>
 * @method void setMin(integer $Min) 设置<p>最小值</p>
 * @method integer getMax() 获取<p>最大值</p>
 * @method void setMax(integer $Max) 设置<p>最大值</p>
 * @method integer getMinItems() 获取<p>最少元素数</p>
 * @method void setMinItems(integer $MinItems) 设置<p>最少元素数</p>
 * @method integer getMaxItems() 获取<p>最多元素数</p>
 * @method void setMaxItems(integer $MaxItems) 设置<p>最多元素数</p>
 */
class RiskRuleParamField extends AbstractModel
{
    /**
     * @var string <p>参数名</p>
     */
    public $Key;

    /**
     * @var string <p>值类型</p>
     */
    public $Type;

    /**
     * @var string <p>控件类型</p>
     */
    public $InputType;

    /**
     * @var string <p>阈值名称</p>
     */
    public $Label;

    /**
     * @var string <p>阈值说明</p>
     */
    public $Description;

    /**
     * @var string <p>默认值</p>
     */
    public $DefaultValue;

    /**
     * @var array <p>可选项</p>
     */
    public $SelectOption;

    /**
     * @var string <p>格式校验器名</p>
     */
    public $Rule;

    /**
     * @var integer <p>最小值</p>
     */
    public $Min;

    /**
     * @var integer <p>最大值</p>
     */
    public $Max;

    /**
     * @var integer <p>最少元素数</p>
     */
    public $MinItems;

    /**
     * @var integer <p>最多元素数</p>
     */
    public $MaxItems;

    /**
     * @param string $Key <p>参数名</p>
     * @param string $Type <p>值类型</p>
     * @param string $InputType <p>控件类型</p>
     * @param string $Label <p>阈值名称</p>
     * @param string $Description <p>阈值说明</p>
     * @param string $DefaultValue <p>默认值</p>
     * @param array $SelectOption <p>可选项</p>
     * @param string $Rule <p>格式校验器名</p>
     * @param integer $Min <p>最小值</p>
     * @param integer $Max <p>最大值</p>
     * @param integer $MinItems <p>最少元素数</p>
     * @param integer $MaxItems <p>最多元素数</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("InputType",$param) and $param["InputType"] !== null) {
            $this->InputType = $param["InputType"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("DefaultValue",$param) and $param["DefaultValue"] !== null) {
            $this->DefaultValue = $param["DefaultValue"];
        }

        if (array_key_exists("SelectOption",$param) and $param["SelectOption"] !== null) {
            $this->SelectOption = [];
            foreach ($param["SelectOption"] as $key => $value){
                $obj = new RiskRuleParamOption();
                $obj->deserialize($value);
                array_push($this->SelectOption, $obj);
            }
        }

        if (array_key_exists("Rule",$param) and $param["Rule"] !== null) {
            $this->Rule = $param["Rule"];
        }

        if (array_key_exists("Min",$param) and $param["Min"] !== null) {
            $this->Min = $param["Min"];
        }

        if (array_key_exists("Max",$param) and $param["Max"] !== null) {
            $this->Max = $param["Max"];
        }

        if (array_key_exists("MinItems",$param) and $param["MinItems"] !== null) {
            $this->MinItems = $param["MinItems"];
        }

        if (array_key_exists("MaxItems",$param) and $param["MaxItems"] !== null) {
            $this->MaxItems = $param["MaxItems"];
        }
    }
}
