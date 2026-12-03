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
 * 聚合指标所包含的数据集及其对应的评测指标
 *
 * @method string getDatasetName() 获取数据集名称
 * @method void setDatasetName(string $DatasetName) 设置数据集名称
 * @method array getMetricNames() 获取评测指标名称
 * @method void setMetricNames(array $MetricNames) 设置评测指标名称
 */
class DetailedMetric extends AbstractModel
{
    /**
     * @var string 数据集名称
     */
    public $DatasetName;

    /**
     * @var array 评测指标名称
     */
    public $MetricNames;

    /**
     * @param string $DatasetName 数据集名称
     * @param array $MetricNames 评测指标名称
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
        if (array_key_exists("DatasetName",$param) and $param["DatasetName"] !== null) {
            $this->DatasetName = $param["DatasetName"];
        }

        if (array_key_exists("MetricNames",$param) and $param["MetricNames"] !== null) {
            $this->MetricNames = $param["MetricNames"];
        }
    }
}
