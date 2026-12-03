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
 * 基线指标
 *
 * @method string getName() 获取基线指标名，仅支持中英文、数字、下划线、短横，只能以中英文、数字开头，最大长度256
 * @method void setName(string $Name) 设置基线指标名，仅支持中英文、数字、下划线、短横，只能以中英文、数字开头，最大长度256
 * @method float getValue() 获取指标值
 * @method void setValue(float $Value) 设置指标值
 * @method float getUpperDeviation() 获取上偏差
 * @method void setUpperDeviation(float $UpperDeviation) 设置上偏差
 * @method float getLowerDeviation() 获取下偏差
 * @method void setLowerDeviation(float $LowerDeviation) 设置下偏差
 */
class BaselineMetric extends AbstractModel
{
    /**
     * @var string 基线指标名，仅支持中英文、数字、下划线、短横，只能以中英文、数字开头，最大长度256
     */
    public $Name;

    /**
     * @var float 指标值
     */
    public $Value;

    /**
     * @var float 上偏差
     */
    public $UpperDeviation;

    /**
     * @var float 下偏差
     */
    public $LowerDeviation;

    /**
     * @param string $Name 基线指标名，仅支持中英文、数字、下划线、短横，只能以中英文、数字开头，最大长度256
     * @param float $Value 指标值
     * @param float $UpperDeviation 上偏差
     * @param float $LowerDeviation 下偏差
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

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("UpperDeviation",$param) and $param["UpperDeviation"] !== null) {
            $this->UpperDeviation = $param["UpperDeviation"];
        }

        if (array_key_exists("LowerDeviation",$param) and $param["LowerDeviation"] !== null) {
            $this->LowerDeviation = $param["LowerDeviation"];
        }
    }
}
