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
 * 评测数据集-评测指标分数范围
 *
 * @method string getName() 获取<p>评测指标名称</p>
 * @method void setName(string $Name) 设置<p>评测指标名称</p>
 * @method float getMin() 获取<p>该评测指标下最小评分值</p>
 * @method void setMin(float $Min) 设置<p>该评测指标下最小评分值</p>
 * @method float getMax() 获取<p>该评测指标下最大评分值</p>
 * @method void setMax(float $Max) 设置<p>该评测指标下最大评分值</p>
 */
class MetricScoreRange extends AbstractModel
{
    /**
     * @var string <p>评测指标名称</p>
     */
    public $Name;

    /**
     * @var float <p>该评测指标下最小评分值</p>
     */
    public $Min;

    /**
     * @var float <p>该评测指标下最大评分值</p>
     */
    public $Max;

    /**
     * @param string $Name <p>评测指标名称</p>
     * @param float $Min <p>该评测指标下最小评分值</p>
     * @param float $Max <p>该评测指标下最大评分值</p>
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

        if (array_key_exists("Min",$param) and $param["Min"] !== null) {
            $this->Min = $param["Min"];
        }

        if (array_key_exists("Max",$param) and $param["Max"] !== null) {
            $this->Max = $param["Max"];
        }
    }
}
