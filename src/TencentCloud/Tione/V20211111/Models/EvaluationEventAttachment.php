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
 * 评测时间附属信息
 *
 * @method string getType() 获取附属信息类别
 * @method void setType(string $Type) 设置附属信息类别
 * @method array getObjectiveMetrics() 获取客观评测指标
 * @method void setObjectiveMetrics(array $ObjectiveMetrics) 设置客观评测指标
 * @method array getJudgedMetrics() 获取如果 Type == `JudgedMetrics`，则返回自动评测指标数组
 * @method void setJudgedMetrics(array $JudgedMetrics) 设置如果 Type == `JudgedMetrics`，则返回自动评测指标数组
 */
class EvaluationEventAttachment extends AbstractModel
{
    /**
     * @var string 附属信息类别
     */
    public $Type;

    /**
     * @var array 客观评测指标
     */
    public $ObjectiveMetrics;

    /**
     * @var array 如果 Type == `JudgedMetrics`，则返回自动评测指标数组
     */
    public $JudgedMetrics;

    /**
     * @param string $Type 附属信息类别
     * @param array $ObjectiveMetrics 客观评测指标
     * @param array $JudgedMetrics 如果 Type == `JudgedMetrics`，则返回自动评测指标数组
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("ObjectiveMetrics",$param) and $param["ObjectiveMetrics"] !== null) {
            $this->ObjectiveMetrics = [];
            foreach ($param["ObjectiveMetrics"] as $key => $value){
                $obj = new ObjectiveMetric();
                $obj->deserialize($value);
                array_push($this->ObjectiveMetrics, $obj);
            }
        }

        if (array_key_exists("JudgedMetrics",$param) and $param["JudgedMetrics"] !== null) {
            $this->JudgedMetrics = [];
            foreach ($param["JudgedMetrics"] as $key => $value){
                $obj = new JudgedMetric();
                $obj->deserialize($value);
                array_push($this->JudgedMetrics, $obj);
            }
        }
    }
}
