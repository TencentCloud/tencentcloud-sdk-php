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
 * DescribeCloudNativeAPIGatewayConsumerGroupList请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例id</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例id</p>
 * @method integer getLimit() 获取<p>必填，每页条数范围 [1, 100]，作用于整个合并列表。</p>
 * @method void setLimit(integer $Limit) 设置<p>必填，每页条数范围 [1, 100]，作用于整个合并列表。</p>
 * @method integer getOffset() 获取<p>整个合并列表的起始位置，从 0 开始。</p>
 * @method void setOffset(integer $Offset) 设置<p>整个合并列表的起始位置，从 0 开始。</p>
 */
class DescribeCloudNativeAPIGatewayConsumerGroupListRequest extends AbstractModel
{
    /**
     * @var string <p>网关实例id</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>必填，每页条数范围 [1, 100]，作用于整个合并列表。</p>
     */
    public $Limit;

    /**
     * @var integer <p>整个合并列表的起始位置，从 0 开始。</p>
     */
    public $Offset;

    /**
     * @param string $GatewayId <p>网关实例id</p>
     * @param integer $Limit <p>必填，每页条数范围 [1, 100]，作用于整个合并列表。</p>
     * @param integer $Offset <p>整个合并列表的起始位置，从 0 开始。</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }
    }
}
