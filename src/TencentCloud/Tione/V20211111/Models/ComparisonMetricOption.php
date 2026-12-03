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
 * 任务报告对比中某个评测项下的可选指标
 *
 * @method string getName() 获取指标名称
 * @method void setName(string $Name) 设置指标名称
 * @method string getUnit() 获取指标单位；效果指标取落库结果里的单位，性能指标按既有约定含在指标名中，此时为空
 * @method void setUnit(string $Unit) 设置指标单位；效果指标取落库结果里的单位，性能指标按既有约定含在指标名中，此时为空
 */
class ComparisonMetricOption extends AbstractModel
{
    /**
     * @var string 指标名称
     */
    public $Name;

    /**
     * @var string 指标单位；效果指标取落库结果里的单位，性能指标按既有约定含在指标名中，此时为空
     */
    public $Unit;

    /**
     * @param string $Name 指标名称
     * @param string $Unit 指标单位；效果指标取落库结果里的单位，性能指标按既有约定含在指标名中，此时为空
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
    }
}
