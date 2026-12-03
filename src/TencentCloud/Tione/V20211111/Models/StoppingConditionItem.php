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
 * 单条终止条件（key-value 结构）
 *
 * @method string getKey() 获取指标名，达到对应 Value 阈值后停止，常见取值： "MaxTTFT":              最大 TTFT（秒） "MaxTPOT":              最大 TPOT（秒） "MaxE2E":               最大 E2E（秒）
 * @method void setKey(string $Key) 设置指标名，达到对应 Value 阈值后停止，常见取值： "MaxTTFT":              最大 TTFT（秒） "MaxTPOT":              最大 TPOT（秒） "MaxE2E":               最大 E2E（秒）
 * @method float getValue() 获取该指标对应的阈值
 * @method void setValue(float $Value) 设置该指标对应的阈值
 */
class StoppingConditionItem extends AbstractModel
{
    /**
     * @var string 指标名，达到对应 Value 阈值后停止，常见取值： "MaxTTFT":              最大 TTFT（秒） "MaxTPOT":              最大 TPOT（秒） "MaxE2E":               最大 E2E（秒）
     */
    public $Key;

    /**
     * @var float 该指标对应的阈值
     */
    public $Value;

    /**
     * @param string $Key 指标名，达到对应 Value 阈值后停止，常见取值： "MaxTTFT":              最大 TTFT（秒） "MaxTPOT":              最大 TPOT（秒） "MaxE2E":               最大 E2E（秒）
     * @param float $Value 该指标对应的阈值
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

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }
    }
}
