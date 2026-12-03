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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 基线对比中某个评测项下的可选指标
 *
 * @method string getName() 获取指标名称
 * @method void setName(string $Name) 设置指标名称
 * @method string getUnit() 获取指标单位，基线对比中恒为空：基线只保存指标名、值和上下偏差 性能指标的单位按既有约定包含在指标名中，例如 "TTFT(s)"，前端从指标名读取
 * @method void setUnit(string $Unit) 设置指标单位，基线对比中恒为空：基线只保存指标名、值和上下偏差 性能指标的单位按既有约定包含在指标名中，例如 "TTFT(s)"，前端从指标名读取
 * @method boolean getDefaultSelected() 获取恒为 true：可用指标即默认选中的指标，与所在评测集是否被默认选中无关 这样用户手工切到非共同评测集时前端仍有默认指标可用
 * @method void setDefaultSelected(boolean $DefaultSelected) 设置恒为 true：可用指标即默认选中的指标，与所在评测集是否被默认选中无关 这样用户手工切到非共同评测集时前端仍有默认指标可用
 */
class BaselineComparisonMetricOption extends AbstractModel
{
    /**
     * @var string 指标名称
     */
    public $Name;

    /**
     * @var string 指标单位，基线对比中恒为空：基线只保存指标名、值和上下偏差 性能指标的单位按既有约定包含在指标名中，例如 "TTFT(s)"，前端从指标名读取
     */
    public $Unit;

    /**
     * @var boolean 恒为 true：可用指标即默认选中的指标，与所在评测集是否被默认选中无关 这样用户手工切到非共同评测集时前端仍有默认指标可用
     */
    public $DefaultSelected;

    /**
     * @param string $Name 指标名称
     * @param string $Unit 指标单位，基线对比中恒为空：基线只保存指标名、值和上下偏差 性能指标的单位按既有约定包含在指标名中，例如 "TTFT(s)"，前端从指标名读取
     * @param boolean $DefaultSelected 恒为 true：可用指标即默认选中的指标，与所在评测集是否被默认选中无关 这样用户手工切到非共同评测集时前端仍有默认指标可用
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Unit",$param) and $param["Unit"] !== null) {
            $this->Unit = $param["Unit"];
        }

        if (array_key_exists("DefaultSelected",$param) and $param["DefaultSelected"] !== null) {
            $this->DefaultSelected = $param["DefaultSelected"];
        }
    }
}
