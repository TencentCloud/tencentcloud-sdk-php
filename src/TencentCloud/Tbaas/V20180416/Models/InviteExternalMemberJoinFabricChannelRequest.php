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
namespace TencentCloud\Tbaas\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * InviteExternalMemberJoinFabricChannel请求参数结构体
 *
 * @method string getClusterId() 获取<p>网络ID</p>
 * @method void setClusterId(string $ClusterId) 设置<p>网络ID</p>
 * @method integer getChannelId() 获取<p>通道ID</p>
 * @method void setChannelId(integer $ChannelId) 设置<p>通道ID</p>
 * @method integer getExternalBaaSId() 获取<p>外部BaaS Id</p>
 * @method void setExternalBaaSId(integer $ExternalBaaSId) 设置<p>外部BaaS Id</p>
 * @method string getExternalMemberAppId() 获取<p>外部成员AppId</p>
 * @method void setExternalMemberAppId(string $ExternalMemberAppId) 设置<p>外部成员AppId</p>
 * @method integer getLimitOrdererCount() 获取<p>限制共识节点（Orderer）数量</p>
 * @method void setLimitOrdererCount(integer $LimitOrdererCount) 设置<p>限制共识节点（Orderer）数量</p>
 */
class InviteExternalMemberJoinFabricChannelRequest extends AbstractModel
{
    /**
     * @var string <p>网络ID</p>
     */
    public $ClusterId;

    /**
     * @var integer <p>通道ID</p>
     */
    public $ChannelId;

    /**
     * @var integer <p>外部BaaS Id</p>
     */
    public $ExternalBaaSId;

    /**
     * @var string <p>外部成员AppId</p>
     */
    public $ExternalMemberAppId;

    /**
     * @var integer <p>限制共识节点（Orderer）数量</p>
     */
    public $LimitOrdererCount;

    /**
     * @param string $ClusterId <p>网络ID</p>
     * @param integer $ChannelId <p>通道ID</p>
     * @param integer $ExternalBaaSId <p>外部BaaS Id</p>
     * @param string $ExternalMemberAppId <p>外部成员AppId</p>
     * @param integer $LimitOrdererCount <p>限制共识节点（Orderer）数量</p>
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
        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("ChannelId",$param) and $param["ChannelId"] !== null) {
            $this->ChannelId = $param["ChannelId"];
        }

        if (array_key_exists("ExternalBaaSId",$param) and $param["ExternalBaaSId"] !== null) {
            $this->ExternalBaaSId = $param["ExternalBaaSId"];
        }

        if (array_key_exists("ExternalMemberAppId",$param) and $param["ExternalMemberAppId"] !== null) {
            $this->ExternalMemberAppId = $param["ExternalMemberAppId"];
        }

        if (array_key_exists("LimitOrdererCount",$param) and $param["LimitOrdererCount"] !== null) {
            $this->LimitOrdererCount = $param["LimitOrdererCount"];
        }
    }
}
