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
 * DescribePerformanceEvaluationMetrics返回参数结构体
 *
 * @method array getModelMetrics() 获取<p>模型压测结果</p>
 * @method void setModelMetrics(array $ModelMetrics) 设置<p>模型压测结果</p>
 * @method array getModelMetricConclusionConfigList() 获取<p>模型压测结论</p>
 * @method void setModelMetricConclusionConfigList(array $ModelMetricConclusionConfigList) 设置<p>模型压测结论</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribePerformanceEvaluationMetricsResponse extends AbstractModel
{
    /**
     * @var array <p>模型压测结果</p>
     */
    public $ModelMetrics;

    /**
     * @var array <p>模型压测结论</p>
     */
    public $ModelMetricConclusionConfigList;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $ModelMetrics <p>模型压测结果</p>
     * @param array $ModelMetricConclusionConfigList <p>模型压测结论</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("ModelMetrics",$param) and $param["ModelMetrics"] !== null) {
            $this->ModelMetrics = [];
            foreach ($param["ModelMetrics"] as $key => $value){
                $obj = new PerformanceModelMetrics();
                $obj->deserialize($value);
                array_push($this->ModelMetrics, $obj);
            }
        }

        if (array_key_exists("ModelMetricConclusionConfigList",$param) and $param["ModelMetricConclusionConfigList"] !== null) {
            $this->ModelMetricConclusionConfigList = [];
            foreach ($param["ModelMetricConclusionConfigList"] as $key => $value){
                $obj = new ModelMetricConclusionConfig();
                $obj->deserialize($value);
                array_push($this->ModelMetricConclusionConfigList, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
