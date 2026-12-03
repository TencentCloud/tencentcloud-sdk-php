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
 * 指标和权重
 *
 * @method JudgedMetric getMetric() 获取模型在该数据集下的一个评测指标
 * @method void setMetric(JudgedMetric $Metric) 设置模型在该数据集下的一个评测指标
 * @method float getWeight() 获取该指标的权重
 * @method void setWeight(float $Weight) 设置该指标的权重
 */
class JudgedMetricAndWeight extends AbstractModel
{
    /**
     * @var JudgedMetric 模型在该数据集下的一个评测指标
     */
    public $Metric;

    /**
     * @var float 该指标的权重
     */
    public $Weight;

    /**
     * @param JudgedMetric $Metric 模型在该数据集下的一个评测指标
     * @param float $Weight 该指标的权重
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
        if (array_key_exists("Metric",$param) and $param["Metric"] !== null) {
            $this->Metric = new JudgedMetric();
            $this->Metric->deserialize($param["Metric"]);
        }

        if (array_key_exists("Weight",$param) and $param["Weight"] !== null) {
            $this->Weight = $param["Weight"];
        }
    }
}
