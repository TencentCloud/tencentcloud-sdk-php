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
namespace TencentCloud\Fwm\V20250611\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeOrganMembers返回参数结构体
 *
 * @method integer getTotalCount() 获取<p>集团成员总数</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>集团成员总数</p>
 * @method array getMembers() 获取<p>集团成员列表</p>
 * @method void setMembers(array $Members) 设置<p>集团成员列表</p>
 * @method array getWafSharerCandidates() 获取<p>共享者列表</p>
 * @method void setWafSharerCandidates(array $WafSharerCandidates) 设置<p>共享者列表</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeOrganMembersResponse extends AbstractModel
{
    /**
     * @var integer <p>集团成员总数</p>
     */
    public $TotalCount;

    /**
     * @var array <p>集团成员列表</p>
     */
    public $Members;

    /**
     * @var array <p>共享者列表</p>
     */
    public $WafSharerCandidates;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $TotalCount <p>集团成员总数</p>
     * @param array $Members <p>集团成员列表</p>
     * @param array $WafSharerCandidates <p>共享者列表</p>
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

        if (array_key_exists("Members",$param) and $param["Members"] !== null) {
            $this->Members = [];
            foreach ($param["Members"] as $key => $value){
                $obj = new OrganMemberItem();
                $obj->deserialize($value);
                array_push($this->Members, $obj);
            }
        }

        if (array_key_exists("WafSharerCandidates",$param) and $param["WafSharerCandidates"] !== null) {
            $this->WafSharerCandidates = [];
            foreach ($param["WafSharerCandidates"] as $key => $value){
                $obj = new MemberInfo();
                $obj->deserialize($value);
                array_push($this->WafSharerCandidates, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
