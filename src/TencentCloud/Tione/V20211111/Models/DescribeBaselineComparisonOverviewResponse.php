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
 * DescribeBaselineComparisonOverview返回参数结构体
 *
 * @method integer getModelCount() 获取去重后的模型身份数
 * @method void setModelCount(integer $ModelCount) 设置去重后的模型身份数
 * @method integer getBaselineCount() 获取可对比基线数
 * @method void setBaselineCount(integer $BaselineCount) 设置可对比基线数
 * @method integer getEvaluationSetCount() 获取去重后的评测集键数
 * @method void setEvaluationSetCount(integer $EvaluationSetCount) 设置去重后的评测集键数
 * @method integer getMetricCount() 获取去重后的评测集键加指标名组合数，同名指标分属不同评测集时分别计数
 * @method void setMetricCount(integer $MetricCount) 设置去重后的评测集键加指标名组合数，同名指标分属不同评测集时分别计数
 * @method array getModels() 获取按模型身份聚合的基线摘要，按模型名称、供应商、版本、卡型升序
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModels(array $Models) 设置按模型身份聚合的基线摘要，按模型名称、供应商、版本、卡型升序
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeBaselineComparisonOverviewResponse extends AbstractModel
{
    /**
     * @var integer 去重后的模型身份数
     */
    public $ModelCount;

    /**
     * @var integer 可对比基线数
     */
    public $BaselineCount;

    /**
     * @var integer 去重后的评测集键数
     */
    public $EvaluationSetCount;

    /**
     * @var integer 去重后的评测集键加指标名组合数，同名指标分属不同评测集时分别计数
     */
    public $MetricCount;

    /**
     * @var array 按模型身份聚合的基线摘要，按模型名称、供应商、版本、卡型升序
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Models;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $ModelCount 去重后的模型身份数
     * @param integer $BaselineCount 可对比基线数
     * @param integer $EvaluationSetCount 去重后的评测集键数
     * @param integer $MetricCount 去重后的评测集键加指标名组合数，同名指标分属不同评测集时分别计数
     * @param array $Models 按模型身份聚合的基线摘要，按模型名称、供应商、版本、卡型升序
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("ModelCount",$param) and $param["ModelCount"] !== null) {
            $this->ModelCount = $param["ModelCount"];
        }

        if (array_key_exists("BaselineCount",$param) and $param["BaselineCount"] !== null) {
            $this->BaselineCount = $param["BaselineCount"];
        }

        if (array_key_exists("EvaluationSetCount",$param) and $param["EvaluationSetCount"] !== null) {
            $this->EvaluationSetCount = $param["EvaluationSetCount"];
        }

        if (array_key_exists("MetricCount",$param) and $param["MetricCount"] !== null) {
            $this->MetricCount = $param["MetricCount"];
        }

        if (array_key_exists("Models",$param) and $param["Models"] !== null) {
            $this->Models = [];
            foreach ($param["Models"] as $key => $value){
                $obj = new BaselineComparisonModelSummary();
                $obj->deserialize($value);
                array_push($this->Models, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
