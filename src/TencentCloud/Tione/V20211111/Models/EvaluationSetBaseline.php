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
 * 评测集的基线标准
 *
 * @method string getEvaluationSetId() 获取评测项ID
 * @method void setEvaluationSetId(string $EvaluationSetId) 设置评测项ID
 * @method string getName() 获取评测项名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
 * @method void setName(string $Name) 设置评测项名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
 * @method array getBaselineMetricList() 获取基线指标列表，至少1个元素；每个元素的名称不重复，且名称集合等于对应评测项的Dataset.MetricNames
 * @method void setBaselineMetricList(array $BaselineMetricList) 设置基线指标列表，至少1个元素；每个元素的名称不重复，且名称集合等于对应评测项的Dataset.MetricNames
 * @method string getConfigName() 获取压测配置名称，取 PerformanceEvaluationConfig.Name 性能基线用于区分同一评测项下的多组压测配置，例如“并发10-短文本”和“并发50-长文本” 【后端校验】1. Category 为 EFFICIENCY 以外的基线必须为空; 2. 历史性能基线为空时按空配置参与对比
 * @method void setConfigName(string $ConfigName) 设置压测配置名称，取 PerformanceEvaluationConfig.Name 性能基线用于区分同一评测项下的多组压测配置，例如“并发10-短文本”和“并发50-长文本” 【后端校验】1. Category 为 EFFICIENCY 以外的基线必须为空; 2. 历史性能基线为空时按空配置参与对比
 */
class EvaluationSetBaseline extends AbstractModel
{
    /**
     * @var string 评测项ID
     */
    public $EvaluationSetId;

    /**
     * @var string 评测项名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
     */
    public $Name;

    /**
     * @var array 基线指标列表，至少1个元素；每个元素的名称不重复，且名称集合等于对应评测项的Dataset.MetricNames
     */
    public $BaselineMetricList;

    /**
     * @var string 压测配置名称，取 PerformanceEvaluationConfig.Name 性能基线用于区分同一评测项下的多组压测配置，例如“并发10-短文本”和“并发50-长文本” 【后端校验】1. Category 为 EFFICIENCY 以外的基线必须为空; 2. 历史性能基线为空时按空配置参与对比
     */
    public $ConfigName;

    /**
     * @param string $EvaluationSetId 评测项ID
     * @param string $Name 评测项名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头
     * @param array $BaselineMetricList 基线指标列表，至少1个元素；每个元素的名称不重复，且名称集合等于对应评测项的Dataset.MetricNames
     * @param string $ConfigName 压测配置名称，取 PerformanceEvaluationConfig.Name 性能基线用于区分同一评测项下的多组压测配置，例如“并发10-短文本”和“并发50-长文本” 【后端校验】1. Category 为 EFFICIENCY 以外的基线必须为空; 2. 历史性能基线为空时按空配置参与对比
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
        if (array_key_exists("EvaluationSetId",$param) and $param["EvaluationSetId"] !== null) {
            $this->EvaluationSetId = $param["EvaluationSetId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("BaselineMetricList",$param) and $param["BaselineMetricList"] !== null) {
            $this->BaselineMetricList = [];
            foreach ($param["BaselineMetricList"] as $key => $value){
                $obj = new BaselineMetric();
                $obj->deserialize($value);
                array_push($this->BaselineMetricList, $obj);
            }
        }

        if (array_key_exists("ConfigName",$param) and $param["ConfigName"] !== null) {
            $this->ConfigName = $param["ConfigName"];
        }
    }
}
