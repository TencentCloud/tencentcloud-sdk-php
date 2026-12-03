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
 * DescribePerformanceEvaluationReuseCandidates返回参数结构体
 *
 * @method integer getTotalTaskCount() 获取命中的逻辑任务总数（MainTaskId 去重后）
 * @method void setTotalTaskCount(integer $TotalTaskCount) 设置命中的逻辑任务总数（MainTaskId 去重后）
 * @method array getCountsByDataset() 获取按压测配置名称聚合的逻辑任务数量（字段名沿用通用结构）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCountsByDataset(array $CountsByDataset) 设置按压测配置名称聚合的逻辑任务数量（字段名沿用通用结构）
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getCandidates() 获取当前页的 execution 候选，供用户选择具体 execution 复用
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCandidates(array $Candidates) 设置当前页的 execution 候选，供用户选择具体 execution 复用
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribePerformanceEvaluationReuseCandidatesResponse extends AbstractModel
{
    /**
     * @var integer 命中的逻辑任务总数（MainTaskId 去重后）
     */
    public $TotalTaskCount;

    /**
     * @var array 按压测配置名称聚合的逻辑任务数量（字段名沿用通用结构）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CountsByDataset;

    /**
     * @var array 当前页的 execution 候选，供用户选择具体 execution 复用
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Candidates;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $TotalTaskCount 命中的逻辑任务总数（MainTaskId 去重后）
     * @param array $CountsByDataset 按压测配置名称聚合的逻辑任务数量（字段名沿用通用结构）
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Candidates 当前页的 execution 候选，供用户选择具体 execution 复用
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
        if (array_key_exists("TotalTaskCount",$param) and $param["TotalTaskCount"] !== null) {
            $this->TotalTaskCount = $param["TotalTaskCount"];
        }

        if (array_key_exists("CountsByDataset",$param) and $param["CountsByDataset"] !== null) {
            $this->CountsByDataset = [];
            foreach ($param["CountsByDataset"] as $key => $value){
                $obj = new EvaluationCountByDataset();
                $obj->deserialize($value);
                array_push($this->CountsByDataset, $obj);
            }
        }

        if (array_key_exists("Candidates",$param) and $param["Candidates"] !== null) {
            $this->Candidates = [];
            foreach ($param["Candidates"] as $key => $value){
                $obj = new PerformanceEvaluationReuseCandidate();
                $obj->deserialize($value);
                array_push($this->Candidates, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
