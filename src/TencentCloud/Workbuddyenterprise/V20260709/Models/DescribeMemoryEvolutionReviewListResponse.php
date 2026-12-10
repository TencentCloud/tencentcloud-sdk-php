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
 * DescribeMemoryEvolutionReviewList返回参数结构体
 *
 * @method integer getTotalCount() 获取满足过滤条件的总数
 * @method void setTotalCount(integer $TotalCount) 设置满足过滤条件的总数
 * @method integer getExpiringSoonCount() 获取待审中 48 小时内到期的数量
 * @method void setExpiringSoonCount(integer $ExpiringSoonCount) 设置待审中 48 小时内到期的数量
 * @method array getReviewSet() 获取待办列表（分页后），最近创建的在前；空为 []
 * @method void setReviewSet(array $ReviewSet) 设置待办列表（分页后），最近创建的在前；空为 []
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeMemoryEvolutionReviewListResponse extends AbstractModel
{
    /**
     * @var integer 满足过滤条件的总数
     */
    public $TotalCount;

    /**
     * @var integer 待审中 48 小时内到期的数量
     */
    public $ExpiringSoonCount;

    /**
     * @var array 待办列表（分页后），最近创建的在前；空为 []
     */
    public $ReviewSet;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $TotalCount 满足过滤条件的总数
     * @param integer $ExpiringSoonCount 待审中 48 小时内到期的数量
     * @param array $ReviewSet 待办列表（分页后），最近创建的在前；空为 []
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

        if (array_key_exists("ExpiringSoonCount",$param) and $param["ExpiringSoonCount"] !== null) {
            $this->ExpiringSoonCount = $param["ExpiringSoonCount"];
        }

        if (array_key_exists("ReviewSet",$param) and $param["ReviewSet"] !== null) {
            $this->ReviewSet = [];
            foreach ($param["ReviewSet"] as $key => $value){
                $obj = new MemoryEvolutionTodo();
                $obj->deserialize($value);
                array_push($this->ReviewSet, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
