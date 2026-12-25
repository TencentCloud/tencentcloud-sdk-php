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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCloudNativeAPIGatewayConsumerGroupList返回参数结构体
 *
 * @method CNAPIGwConsumerGroupList getResult() 获取<p>普通查询返回合并列表及总数，保持原字段结构。存量组保留 cg-*，部门用 UUID；部门 Status 映射为 Enable/Disable（soft_deleted 原样），BindCount 为直属成员数，缺失时间返回空字符串。SourceType 保持公共资源来源语义，实例内部门为 Private，SyncedVersion 为空。授权资源查询仍为原组列表。</p>
 * @method void setResult(CNAPIGwConsumerGroupList $Result) 设置<p>普通查询返回合并列表及总数，保持原字段结构。存量组保留 cg-*，部门用 UUID；部门 Status 映射为 Enable/Disable（soft_deleted 原样），BindCount 为直属成员数，缺失时间返回空字符串。SourceType 保持公共资源来源语义，实例内部门为 Private，SyncedVersion 为空。授权资源查询仍为原组列表。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeCloudNativeAPIGatewayConsumerGroupListResponse extends AbstractModel
{
    /**
     * @var CNAPIGwConsumerGroupList <p>普通查询返回合并列表及总数，保持原字段结构。存量组保留 cg-*，部门用 UUID；部门 Status 映射为 Enable/Disable（soft_deleted 原样），BindCount 为直属成员数，缺失时间返回空字符串。SourceType 保持公共资源来源语义，实例内部门为 Private，SyncedVersion 为空。授权资源查询仍为原组列表。</p>
     */
    public $Result;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param CNAPIGwConsumerGroupList $Result <p>普通查询返回合并列表及总数，保持原字段结构。存量组保留 cg-*，部门用 UUID；部门 Status 映射为 Enable/Disable（soft_deleted 原样），BindCount 为直属成员数，缺失时间返回空字符串。SourceType 保持公共资源来源语义，实例内部门为 Private，SyncedVersion 为空。授权资源查询仍为原组列表。</p>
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
        if (array_key_exists("Result",$param) and $param["Result"] !== null) {
            $this->Result = new CNAPIGwConsumerGroupList();
            $this->Result->deserialize($param["Result"]);
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
