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
 * DescribeEvaluationBuiltInDatasets返回参数结构体
 *
 * @method array getObjevalEntries() 获取<p>内置的客观评测集</p>
 * @method void setObjevalEntries(array $ObjevalEntries) 设置<p>内置的客观评测集</p>
 * @method array getBuiltInEvaluationDatasetList() 获取<p>内置性能评测集配置</p>
 * @method void setBuiltInEvaluationDatasetList(array $BuiltInEvaluationDatasetList) 设置<p>内置性能评测集配置</p>
 * @method array getPerformanceEvaluationConfigList() 获取<p>性能评测配置</p>
 * @method void setPerformanceEvaluationConfigList(array $PerformanceEvaluationConfigList) 设置<p>性能评测配置</p>
 * @method array getPerformanceEvaluationMetricGroupList() 获取<p>性能评测指标组</p>
 * @method void setPerformanceEvaluationMetricGroupList(array $PerformanceEvaluationMetricGroupList) 设置<p>性能评测指标组</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeEvaluationBuiltInDatasetsResponse extends AbstractModel
{
    /**
     * @var array <p>内置的客观评测集</p>
     */
    public $ObjevalEntries;

    /**
     * @var array <p>内置性能评测集配置</p>
     */
    public $BuiltInEvaluationDatasetList;

    /**
     * @var array <p>性能评测配置</p>
     */
    public $PerformanceEvaluationConfigList;

    /**
     * @var array <p>性能评测指标组</p>
     */
    public $PerformanceEvaluationMetricGroupList;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $ObjevalEntries <p>内置的客观评测集</p>
     * @param array $BuiltInEvaluationDatasetList <p>内置性能评测集配置</p>
     * @param array $PerformanceEvaluationConfigList <p>性能评测配置</p>
     * @param array $PerformanceEvaluationMetricGroupList <p>性能评测指标组</p>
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
        if (array_key_exists("ObjevalEntries",$param) and $param["ObjevalEntries"] !== null) {
            $this->ObjevalEntries = [];
            foreach ($param["ObjevalEntries"] as $key => $value){
                $obj = new EvaluationDatasetCategoryEntry();
                $obj->deserialize($value);
                array_push($this->ObjevalEntries, $obj);
            }
        }

        if (array_key_exists("BuiltInEvaluationDatasetList",$param) and $param["BuiltInEvaluationDatasetList"] !== null) {
            $this->BuiltInEvaluationDatasetList = [];
            foreach ($param["BuiltInEvaluationDatasetList"] as $key => $value){
                $obj = new BuiltInEvaluationDataset();
                $obj->deserialize($value);
                array_push($this->BuiltInEvaluationDatasetList, $obj);
            }
        }

        if (array_key_exists("PerformanceEvaluationConfigList",$param) and $param["PerformanceEvaluationConfigList"] !== null) {
            $this->PerformanceEvaluationConfigList = [];
            foreach ($param["PerformanceEvaluationConfigList"] as $key => $value){
                $obj = new PerformanceEvaluationConfig();
                $obj->deserialize($value);
                array_push($this->PerformanceEvaluationConfigList, $obj);
            }
        }

        if (array_key_exists("PerformanceEvaluationMetricGroupList",$param) and $param["PerformanceEvaluationMetricGroupList"] !== null) {
            $this->PerformanceEvaluationMetricGroupList = [];
            foreach ($param["PerformanceEvaluationMetricGroupList"] as $key => $value){
                $obj = new PerformanceEvaluationMetricGroup();
                $obj->deserialize($value);
                array_push($this->PerformanceEvaluationMetricGroupList, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
