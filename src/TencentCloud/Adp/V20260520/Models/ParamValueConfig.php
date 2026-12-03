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
namespace TencentCloud\Adp\V20260520\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 工具入参配置
 *
 * @method integer getParamValueSource() 获取<p>参数配置来源</p><p>取值范围：[0, 2]</p><p>默认值：1</p><p>用户指定数据来源</p>
 * @method void setParamValueSource(integer $ParamValueSource) 设置<p>参数配置来源</p><p>取值范围：[0, 2]</p><p>默认值：1</p><p>用户指定数据来源</p>
 * @method FixedValue getFixedValue() 获取<p>用户指定数据</p>
 * @method void setFixedValue(FixedValue $FixedValue) 设置<p>用户指定数据</p>
 * @method SystemVariable getSystemVariable() 获取<p>系统参数来源</p>
 * @method void setSystemVariable(SystemVariable $SystemVariable) 设置<p>系统参数来源</p>
 */
class ParamValueConfig extends AbstractModel
{
    /**
     * @var integer <p>参数配置来源</p><p>取值范围：[0, 2]</p><p>默认值：1</p><p>用户指定数据来源</p>
     */
    public $ParamValueSource;

    /**
     * @var FixedValue <p>用户指定数据</p>
     */
    public $FixedValue;

    /**
     * @var SystemVariable <p>系统参数来源</p>
     */
    public $SystemVariable;

    /**
     * @param integer $ParamValueSource <p>参数配置来源</p><p>取值范围：[0, 2]</p><p>默认值：1</p><p>用户指定数据来源</p>
     * @param FixedValue $FixedValue <p>用户指定数据</p>
     * @param SystemVariable $SystemVariable <p>系统参数来源</p>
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
        if (array_key_exists("ParamValueSource",$param) and $param["ParamValueSource"] !== null) {
            $this->ParamValueSource = $param["ParamValueSource"];
        }

        if (array_key_exists("FixedValue",$param) and $param["FixedValue"] !== null) {
            $this->FixedValue = new FixedValue();
            $this->FixedValue->deserialize($param["FixedValue"]);
        }

        if (array_key_exists("SystemVariable",$param) and $param["SystemVariable"] !== null) {
            $this->SystemVariable = new SystemVariable();
            $this->SystemVariable->deserialize($param["SystemVariable"]);
        }
    }
}
