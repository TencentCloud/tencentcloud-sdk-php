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
 * 模型性能评测停止条件
 *
 * @method integer getMaxConcurrency() 获取最大并发数，达到后停止（容量探测模式下生效）
 * @method void setMaxConcurrency(integer $MaxConcurrency) 设置最大并发数，达到后停止（容量探测模式下生效）
 * @method integer getMaxDurationInSeconds() 获取最大运行时长（秒），达到后停止
 * @method void setMaxDurationInSeconds(integer $MaxDurationInSeconds) 设置最大运行时长（秒），达到后停止
 * @method float getMaxFailureRate() 获取最大失败率（0~1），达到后停止，例如 0.1 表示 10%
 * @method void setMaxFailureRate(float $MaxFailureRate) 设置最大失败率（0~1），达到后停止，例如 0.1 表示 10%
 * @method float getMinOutputThroughput() 获取token 最低生成速度，单位为 token/s，达到后停止
 * @method void setMinOutputThroughput(float $MinOutputThroughput) 设置token 最低生成速度，单位为 token/s，达到后停止
 * @method array getConditions() 获取其他终止条件列表，采用 key-value 结构，满足任一条件即触发停止
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConditions(array $Conditions) 设置其他终止条件列表，采用 key-value 结构，满足任一条件即触发停止
注意：此字段可能返回 null，表示取不到有效值。
 */
class EvaluationStoppingCondition extends AbstractModel
{
    /**
     * @var integer 最大并发数，达到后停止（容量探测模式下生效）
     */
    public $MaxConcurrency;

    /**
     * @var integer 最大运行时长（秒），达到后停止
     */
    public $MaxDurationInSeconds;

    /**
     * @var float 最大失败率（0~1），达到后停止，例如 0.1 表示 10%
     */
    public $MaxFailureRate;

    /**
     * @var float token 最低生成速度，单位为 token/s，达到后停止
     */
    public $MinOutputThroughput;

    /**
     * @var array 其他终止条件列表，采用 key-value 结构，满足任一条件即触发停止
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Conditions;

    /**
     * @param integer $MaxConcurrency 最大并发数，达到后停止（容量探测模式下生效）
     * @param integer $MaxDurationInSeconds 最大运行时长（秒），达到后停止
     * @param float $MaxFailureRate 最大失败率（0~1），达到后停止，例如 0.1 表示 10%
     * @param float $MinOutputThroughput token 最低生成速度，单位为 token/s，达到后停止
     * @param array $Conditions 其他终止条件列表，采用 key-value 结构，满足任一条件即触发停止
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("MaxConcurrency",$param) and $param["MaxConcurrency"] !== null) {
            $this->MaxConcurrency = $param["MaxConcurrency"];
        }

        if (array_key_exists("MaxDurationInSeconds",$param) and $param["MaxDurationInSeconds"] !== null) {
            $this->MaxDurationInSeconds = $param["MaxDurationInSeconds"];
        }

        if (array_key_exists("MaxFailureRate",$param) and $param["MaxFailureRate"] !== null) {
            $this->MaxFailureRate = $param["MaxFailureRate"];
        }

        if (array_key_exists("MinOutputThroughput",$param) and $param["MinOutputThroughput"] !== null) {
            $this->MinOutputThroughput = $param["MinOutputThroughput"];
        }

        if (array_key_exists("Conditions",$param) and $param["Conditions"] !== null) {
            $this->Conditions = [];
            foreach ($param["Conditions"] as $key => $value){
                $obj = new StoppingConditionItem();
                $obj->deserialize($value);
                array_push($this->Conditions, $obj);
            }
        }
    }
}
