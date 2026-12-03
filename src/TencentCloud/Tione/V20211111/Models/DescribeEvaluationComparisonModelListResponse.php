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
 * DescribeEvaluationComparisonModelList返回参数结构体
 *
 * @method EvaluationTaskStatistics getStatistics() 获取权限范围内的顶部逻辑任务统计，不受当前列表筛选和分页影响
 * @method void setStatistics(EvaluationTaskStatistics $Statistics) 设置权限范围内的顶部逻辑任务统计，不受当前列表筛选和分页影响
 * @method integer getTotalCount() 获取筛选后去重的模型身份总数
 * @method void setTotalCount(integer $TotalCount) 设置筛选后去重的模型身份总数
 * @method array getModels() 获取模型列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModels(array $Models) 设置模型列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeEvaluationComparisonModelListResponse extends AbstractModel
{
    /**
     * @var EvaluationTaskStatistics 权限范围内的顶部逻辑任务统计，不受当前列表筛选和分页影响
     */
    public $Statistics;

    /**
     * @var integer 筛选后去重的模型身份总数
     */
    public $TotalCount;

    /**
     * @var array 模型列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Models;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param EvaluationTaskStatistics $Statistics 权限范围内的顶部逻辑任务统计，不受当前列表筛选和分页影响
     * @param integer $TotalCount 筛选后去重的模型身份总数
     * @param array $Models 模型列表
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
        if (array_key_exists("Statistics",$param) and $param["Statistics"] !== null) {
            $this->Statistics = new EvaluationTaskStatistics();
            $this->Statistics->deserialize($param["Statistics"]);
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("Models",$param) and $param["Models"] !== null) {
            $this->Models = [];
            foreach ($param["Models"] as $key => $value){
                $obj = new EvaluationComparisonModelSummary();
                $obj->deserialize($value);
                array_push($this->Models, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
