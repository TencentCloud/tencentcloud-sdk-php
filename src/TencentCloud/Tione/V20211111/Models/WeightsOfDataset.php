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
 * 数据集与指标权重
 *
 * @method integer getDatasetIndex() 获取评测集索引，从1开始
 * @method void setDatasetIndex(integer $DatasetIndex) 设置评测集索引，从1开始
 * @method float getWeight() 获取该评测集分数占整体分数的权重
 * @method void setWeight(float $Weight) 设置该评测集分数占整体分数的权重
 * @method array getMetricsWeights() 获取指标的名称和权重
 * @method void setMetricsWeights(array $MetricsWeights) 设置指标的名称和权重
 */
class WeightsOfDataset extends AbstractModel
{
    /**
     * @var integer 评测集索引，从1开始
     */
    public $DatasetIndex;

    /**
     * @var float 该评测集分数占整体分数的权重
     */
    public $Weight;

    /**
     * @var array 指标的名称和权重
     */
    public $MetricsWeights;

    /**
     * @param integer $DatasetIndex 评测集索引，从1开始
     * @param float $Weight 该评测集分数占整体分数的权重
     * @param array $MetricsWeights 指标的名称和权重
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
        if (array_key_exists("DatasetIndex",$param) and $param["DatasetIndex"] !== null) {
            $this->DatasetIndex = $param["DatasetIndex"];
        }

        if (array_key_exists("Weight",$param) and $param["Weight"] !== null) {
            $this->Weight = $param["Weight"];
        }

        if (array_key_exists("MetricsWeights",$param) and $param["MetricsWeights"] !== null) {
            $this->MetricsWeights = [];
            foreach ($param["MetricsWeights"] as $key => $value){
                $obj = new WeightOfMetric();
                $obj->deserialize($value);
                array_push($this->MetricsWeights, $obj);
            }
        }
    }
}
