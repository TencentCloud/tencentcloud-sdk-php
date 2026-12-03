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
 * 模型性能评测指标组
 *
 * @method string getName() 获取指标组名称，例如 `TTFT（首Token耗时）`
 * @method void setName(string $Name) 设置指标组名称，例如 `TTFT（首Token耗时）`
 * @method array getMetricIntros() 获取指标简介，包含指标名、介绍和指标单位
 * @method void setMetricIntros(array $MetricIntros) 设置指标简介，包含指标名、介绍和指标单位
 */
class PerformanceEvaluationMetricGroup extends AbstractModel
{
    /**
     * @var string 指标组名称，例如 `TTFT（首Token耗时）`
     */
    public $Name;

    /**
     * @var array 指标简介，包含指标名、介绍和指标单位
     */
    public $MetricIntros;

    /**
     * @param string $Name 指标组名称，例如 `TTFT（首Token耗时）`
     * @param array $MetricIntros 指标简介，包含指标名、介绍和指标单位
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

        if (array_key_exists("MetricIntros",$param) and $param["MetricIntros"] !== null) {
            $this->MetricIntros = [];
            foreach ($param["MetricIntros"] as $key => $value){
                $obj = new MetricIntro();
                $obj->deserialize($value);
                array_push($this->MetricIntros, $obj);
            }
        }
    }
}
