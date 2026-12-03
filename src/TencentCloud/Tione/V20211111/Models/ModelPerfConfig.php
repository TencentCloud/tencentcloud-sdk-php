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
 * 性能评测中模型的压测配置结论
 *
 * @method string getConfigName() 获取压测配置名称，对应 PerformanceEvaluationConfig.Name
 * @method void setConfigName(string $ConfigName) 设置压测配置名称，对应 PerformanceEvaluationConfig.Name
 * @method array getMetricConcurrencyConfigList() 获取各指标选定的并发
 * @method void setMetricConcurrencyConfigList(array $MetricConcurrencyConfigList) 设置各指标选定的并发
 */
class ModelPerfConfig extends AbstractModel
{
    /**
     * @var string 压测配置名称，对应 PerformanceEvaluationConfig.Name
     */
    public $ConfigName;

    /**
     * @var array 各指标选定的并发
     */
    public $MetricConcurrencyConfigList;

    /**
     * @param string $ConfigName 压测配置名称，对应 PerformanceEvaluationConfig.Name
     * @param array $MetricConcurrencyConfigList 各指标选定的并发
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
        if (array_key_exists("ConfigName",$param) and $param["ConfigName"] !== null) {
            $this->ConfigName = $param["ConfigName"];
        }

        if (array_key_exists("MetricConcurrencyConfigList",$param) and $param["MetricConcurrencyConfigList"] !== null) {
            $this->MetricConcurrencyConfigList = [];
            foreach ($param["MetricConcurrencyConfigList"] as $key => $value){
                $obj = new MetricConcurrencyConfig();
                $obj->deserialize($value);
                array_push($this->MetricConcurrencyConfigList, $obj);
            }
        }
    }
}
