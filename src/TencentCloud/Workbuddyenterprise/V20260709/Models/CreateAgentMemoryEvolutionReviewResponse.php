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
namespace TencentCloud\Workbuddyenterprise\V20260709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateAgentMemoryEvolutionReview返回参数结构体
 *
 * @method string getEvolutionId() 获取进化记录 ID
 * @method void setEvolutionId(string $EvolutionId) 设置进化记录 ID
 * @method string getReviewId() 获取审批 ID
 * @method void setReviewId(string $ReviewId) 设置审批 ID
 * @method string getStatus() 获取审批状态：受理时恒为 SUBMITTING（整轮驳回也一样，后台首次跟踪后变为 REJECTED）；命中 ClientToken 时是首次审批当前的状态，可能已是终态
 * @method void setStatus(string $Status) 设置审批状态：受理时恒为 SUBMITTING（整轮驳回也一样，后台首次跟踪后变为 REJECTED）；命中 ClientToken 时是首次审批当前的状态，可能已是终态
 * @method integer getAcceptedChangeCount() 获取发布的变更数，取自 kinfra 审批响应；响应没拿到时用最近一次拉全后的计数
 * @method void setAcceptedChangeCount(integer $AcceptedChangeCount) 设置发布的变更数，取自 kinfra 审批响应；响应没拿到时用最近一次拉全后的计数
 * @method integer getRejectedChangeCount() 获取未发布（被单条驳回）的变更数
 * @method void setRejectedChangeCount(integer $RejectedChangeCount) 设置未发布（被单条驳回）的变更数
 * @method MemberRef getReviewer() 获取审批人
 * @method void setReviewer(MemberRef $Reviewer) 设置审批人
 * @method string getCreatedTime() 获取审批时间（RFC3339，UTC）
 * @method void setCreatedTime(string $CreatedTime) 设置审批时间（RFC3339，UTC）
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class CreateAgentMemoryEvolutionReviewResponse extends AbstractModel
{
    /**
     * @var string 进化记录 ID
     */
    public $EvolutionId;

    /**
     * @var string 审批 ID
     */
    public $ReviewId;

    /**
     * @var string 审批状态：受理时恒为 SUBMITTING（整轮驳回也一样，后台首次跟踪后变为 REJECTED）；命中 ClientToken 时是首次审批当前的状态，可能已是终态
     */
    public $Status;

    /**
     * @var integer 发布的变更数，取自 kinfra 审批响应；响应没拿到时用最近一次拉全后的计数
     */
    public $AcceptedChangeCount;

    /**
     * @var integer 未发布（被单条驳回）的变更数
     */
    public $RejectedChangeCount;

    /**
     * @var MemberRef 审批人
     */
    public $Reviewer;

    /**
     * @var string 审批时间（RFC3339，UTC）
     */
    public $CreatedTime;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $EvolutionId 进化记录 ID
     * @param string $ReviewId 审批 ID
     * @param string $Status 审批状态：受理时恒为 SUBMITTING（整轮驳回也一样，后台首次跟踪后变为 REJECTED）；命中 ClientToken 时是首次审批当前的状态，可能已是终态
     * @param integer $AcceptedChangeCount 发布的变更数，取自 kinfra 审批响应；响应没拿到时用最近一次拉全后的计数
     * @param integer $RejectedChangeCount 未发布（被单条驳回）的变更数
     * @param MemberRef $Reviewer 审批人
     * @param string $CreatedTime 审批时间（RFC3339，UTC）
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
        if (array_key_exists("EvolutionId",$param) and $param["EvolutionId"] !== null) {
            $this->EvolutionId = $param["EvolutionId"];
        }

        if (array_key_exists("ReviewId",$param) and $param["ReviewId"] !== null) {
            $this->ReviewId = $param["ReviewId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("AcceptedChangeCount",$param) and $param["AcceptedChangeCount"] !== null) {
            $this->AcceptedChangeCount = $param["AcceptedChangeCount"];
        }

        if (array_key_exists("RejectedChangeCount",$param) and $param["RejectedChangeCount"] !== null) {
            $this->RejectedChangeCount = $param["RejectedChangeCount"];
        }

        if (array_key_exists("Reviewer",$param) and $param["Reviewer"] !== null) {
            $this->Reviewer = new MemberRef();
            $this->Reviewer->deserialize($param["Reviewer"]);
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
