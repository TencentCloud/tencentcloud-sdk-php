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
 * DescribeObjectiveEvaluations返回参数结构体
 *
 * @method integer getTotalCount() 获取总数
 * @method void setTotalCount(integer $TotalCount) 设置总数
 * @method array getEvaluations() 获取评测列表
 * @method void setEvaluations(array $Evaluations) 设置评测列表
 * @method EvaluationTaskStatistics getStatistics() 获取权限范围内的顶部逻辑任务统计，不受当前列表筛选和分页影响
 * @method void setStatistics(EvaluationTaskStatistics $Statistics) 设置权限范围内的顶部逻辑任务统计，不受当前列表筛选和分页影响
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeObjectiveEvaluationsResponse extends AbstractModel
{
    /**
     * @var integer 总数
     */
    public $TotalCount;

    /**
     * @var array 评测列表
     */
    public $Evaluations;

    /**
     * @var EvaluationTaskStatistics 权限范围内的顶部逻辑任务统计，不受当前列表筛选和分页影响
     */
    public $Statistics;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $TotalCount 总数
     * @param array $Evaluations 评测列表
     * @param EvaluationTaskStatistics $Statistics 权限范围内的顶部逻辑任务统计，不受当前列表筛选和分页影响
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
        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("Evaluations",$param) and $param["Evaluations"] !== null) {
            $this->Evaluations = [];
            foreach ($param["Evaluations"] as $key => $value){
                $obj = new ObjectiveEvaluation();
                $obj->deserialize($value);
                array_push($this->Evaluations, $obj);
            }
        }

        if (array_key_exists("Statistics",$param) and $param["Statistics"] !== null) {
            $this->Statistics = new EvaluationTaskStatistics();
            $this->Statistics->deserialize($param["Statistics"]);
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
