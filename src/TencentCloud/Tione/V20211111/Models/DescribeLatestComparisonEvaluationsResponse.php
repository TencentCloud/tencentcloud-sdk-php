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
 * DescribeLatestComparisonEvaluations返回参数结构体
 *
 * @method array getObjectiveEvaluations() 获取所选的客观评测列表
 * @method void setObjectiveEvaluations(array $ObjectiveEvaluations) 设置所选的客观评测列表
 * @method array getSubjectiveEvaluations() 获取所选的主观评测列表
 * @method void setSubjectiveEvaluations(array $SubjectiveEvaluations) 设置所选的主观评测列表
 * @method string getSavedSpec() 获取保存的聚合指标页面信息
 * @method void setSavedSpec(string $SavedSpec) 设置保存的聚合指标页面信息
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeLatestComparisonEvaluationsResponse extends AbstractModel
{
    /**
     * @var array 所选的客观评测列表
     */
    public $ObjectiveEvaluations;

    /**
     * @var array 所选的主观评测列表
     */
    public $SubjectiveEvaluations;

    /**
     * @var string 保存的聚合指标页面信息
     */
    public $SavedSpec;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $ObjectiveEvaluations 所选的客观评测列表
     * @param array $SubjectiveEvaluations 所选的主观评测列表
     * @param string $SavedSpec 保存的聚合指标页面信息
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
        if (array_key_exists("ObjectiveEvaluations",$param) and $param["ObjectiveEvaluations"] !== null) {
            $this->ObjectiveEvaluations = [];
            foreach ($param["ObjectiveEvaluations"] as $key => $value){
                $obj = new ObjectiveEvaluation();
                $obj->deserialize($value);
                array_push($this->ObjectiveEvaluations, $obj);
            }
        }

        if (array_key_exists("SubjectiveEvaluations",$param) and $param["SubjectiveEvaluations"] !== null) {
            $this->SubjectiveEvaluations = [];
            foreach ($param["SubjectiveEvaluations"] as $key => $value){
                $obj = new SubjectiveEvaluation();
                $obj->deserialize($value);
                array_push($this->SubjectiveEvaluations, $obj);
            }
        }

        if (array_key_exists("SavedSpec",$param) and $param["SavedSpec"] !== null) {
            $this->SavedSpec = $param["SavedSpec"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
