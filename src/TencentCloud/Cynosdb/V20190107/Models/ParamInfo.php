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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 参数信息
 *
 * @method string getCurrentValue() 获取<p>当前值</p>
 * @method void setCurrentValue(string $CurrentValue) 设置<p>当前值</p>
 * @method string getDefault() 获取<p>默认值</p>
 * @method void setDefault(string $Default) 设置<p>默认值</p>
 * @method array getEnumValue() 获取<p>参数为enum/string/bool时，可选值列表</p>
 * @method void setEnumValue(array $EnumValue) 设置<p>参数为enum/string/bool时，可选值列表</p>
 * @method string getMax() 获取<p>参数类型为float/integer时的最大值</p>
 * @method void setMax(string $Max) 设置<p>参数类型为float/integer时的最大值</p>
 * @method string getMin() 获取<p>参数类型为float/integer时的最小值</p>
 * @method void setMin(string $Min) 设置<p>参数类型为float/integer时的最小值</p>
 * @method string getParamName() 获取<p>参数名称</p>
 * @method void setParamName(string $ParamName) 设置<p>参数名称</p>
 * @method integer getNeedReboot() 获取<p>修改参数后，是否需要重启数据库以使参数生效。</p><p>枚举值：</p><ul><li>0： 不需要重启</li><li>1： 需要重启</li></ul>
 * @method void setNeedReboot(integer $NeedReboot) 设置<p>修改参数后，是否需要重启数据库以使参数生效。</p><p>枚举值：</p><ul><li>0： 不需要重启</li><li>1： 需要重启</li></ul>
 * @method string getParamType() 获取<p>参数类型：integer/float/string/enum/bool</p>
 * @method void setParamType(string $ParamType) 设置<p>参数类型：integer/float/string/enum/bool</p>
 * @method string getMatchType() 获取<p>匹配类型，multiVal, regex在参数类型是string时使用</p>
 * @method void setMatchType(string $MatchType) 设置<p>匹配类型，multiVal, regex在参数类型是string时使用</p>
 * @method string getMatchValue() 获取<p>匹配目标值，当multiVal时，各个key用;分割</p>
 * @method void setMatchValue(string $MatchValue) 设置<p>匹配目标值，当multiVal时，各个key用;分割</p>
 * @method string getDescription() 获取<p>参数描述</p>
 * @method void setDescription(string $Description) 设置<p>参数描述</p>
 * @method integer getIsGlobal() 获取<p>是否为全局参数</p>
 * @method void setIsGlobal(integer $IsGlobal) 设置<p>是否为全局参数</p>
 * @method ModifiableInfo getModifiableInfo() 获取<p>参数是否可修改</p>
 * @method void setModifiableInfo(ModifiableInfo $ModifiableInfo) 设置<p>参数是否可修改</p>
 * @method boolean getIsFunc() 获取<p>是否为函数</p>
 * @method void setIsFunc(boolean $IsFunc) 设置<p>是否为函数</p>
 * @method string getFunc() 获取<p>函数</p>
 * @method void setFunc(string $Func) 设置<p>函数</p>
 * @method string getFuncPattern() 获取<p>支持公式的参数的默认公式样式</p>
 * @method void setFuncPattern(string $FuncPattern) 设置<p>支持公式的参数的默认公式样式</p>
 */
class ParamInfo extends AbstractModel
{
    /**
     * @var string <p>当前值</p>
     */
    public $CurrentValue;

    /**
     * @var string <p>默认值</p>
     */
    public $Default;

    /**
     * @var array <p>参数为enum/string/bool时，可选值列表</p>
     */
    public $EnumValue;

    /**
     * @var string <p>参数类型为float/integer时的最大值</p>
     */
    public $Max;

    /**
     * @var string <p>参数类型为float/integer时的最小值</p>
     */
    public $Min;

    /**
     * @var string <p>参数名称</p>
     */
    public $ParamName;

    /**
     * @var integer <p>修改参数后，是否需要重启数据库以使参数生效。</p><p>枚举值：</p><ul><li>0： 不需要重启</li><li>1： 需要重启</li></ul>
     */
    public $NeedReboot;

    /**
     * @var string <p>参数类型：integer/float/string/enum/bool</p>
     */
    public $ParamType;

    /**
     * @var string <p>匹配类型，multiVal, regex在参数类型是string时使用</p>
     */
    public $MatchType;

    /**
     * @var string <p>匹配目标值，当multiVal时，各个key用;分割</p>
     */
    public $MatchValue;

    /**
     * @var string <p>参数描述</p>
     */
    public $Description;

    /**
     * @var integer <p>是否为全局参数</p>
     */
    public $IsGlobal;

    /**
     * @var ModifiableInfo <p>参数是否可修改</p>
     */
    public $ModifiableInfo;

    /**
     * @var boolean <p>是否为函数</p>
     */
    public $IsFunc;

    /**
     * @var string <p>函数</p>
     */
    public $Func;

    /**
     * @var string <p>支持公式的参数的默认公式样式</p>
     */
    public $FuncPattern;

    /**
     * @param string $CurrentValue <p>当前值</p>
     * @param string $Default <p>默认值</p>
     * @param array $EnumValue <p>参数为enum/string/bool时，可选值列表</p>
     * @param string $Max <p>参数类型为float/integer时的最大值</p>
     * @param string $Min <p>参数类型为float/integer时的最小值</p>
     * @param string $ParamName <p>参数名称</p>
     * @param integer $NeedReboot <p>修改参数后，是否需要重启数据库以使参数生效。</p><p>枚举值：</p><ul><li>0： 不需要重启</li><li>1： 需要重启</li></ul>
     * @param string $ParamType <p>参数类型：integer/float/string/enum/bool</p>
     * @param string $MatchType <p>匹配类型，multiVal, regex在参数类型是string时使用</p>
     * @param string $MatchValue <p>匹配目标值，当multiVal时，各个key用;分割</p>
     * @param string $Description <p>参数描述</p>
     * @param integer $IsGlobal <p>是否为全局参数</p>
     * @param ModifiableInfo $ModifiableInfo <p>参数是否可修改</p>
     * @param boolean $IsFunc <p>是否为函数</p>
     * @param string $Func <p>函数</p>
     * @param string $FuncPattern <p>支持公式的参数的默认公式样式</p>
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
        if (array_key_exists("CurrentValue",$param) and $param["CurrentValue"] !== null) {
            $this->CurrentValue = $param["CurrentValue"];
        }

        if (array_key_exists("Default",$param) and $param["Default"] !== null) {
            $this->Default = $param["Default"];
        }

        if (array_key_exists("EnumValue",$param) and $param["EnumValue"] !== null) {
            $this->EnumValue = $param["EnumValue"];
        }

        if (array_key_exists("Max",$param) and $param["Max"] !== null) {
            $this->Max = $param["Max"];
        }

        if (array_key_exists("Min",$param) and $param["Min"] !== null) {
            $this->Min = $param["Min"];
        }

        if (array_key_exists("ParamName",$param) and $param["ParamName"] !== null) {
            $this->ParamName = $param["ParamName"];
        }

        if (array_key_exists("NeedReboot",$param) and $param["NeedReboot"] !== null) {
            $this->NeedReboot = $param["NeedReboot"];
        }

        if (array_key_exists("ParamType",$param) and $param["ParamType"] !== null) {
            $this->ParamType = $param["ParamType"];
        }

        if (array_key_exists("MatchType",$param) and $param["MatchType"] !== null) {
            $this->MatchType = $param["MatchType"];
        }

        if (array_key_exists("MatchValue",$param) and $param["MatchValue"] !== null) {
            $this->MatchValue = $param["MatchValue"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("IsGlobal",$param) and $param["IsGlobal"] !== null) {
            $this->IsGlobal = $param["IsGlobal"];
        }

        if (array_key_exists("ModifiableInfo",$param) and $param["ModifiableInfo"] !== null) {
            $this->ModifiableInfo = new ModifiableInfo();
            $this->ModifiableInfo->deserialize($param["ModifiableInfo"]);
        }

        if (array_key_exists("IsFunc",$param) and $param["IsFunc"] !== null) {
            $this->IsFunc = $param["IsFunc"];
        }

        if (array_key_exists("Func",$param) and $param["Func"] !== null) {
            $this->Func = $param["Func"];
        }

        if (array_key_exists("FuncPattern",$param) and $param["FuncPattern"] !== null) {
            $this->FuncPattern = $param["FuncPattern"];
        }
    }
}
