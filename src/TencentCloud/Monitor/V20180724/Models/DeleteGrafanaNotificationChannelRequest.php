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
namespace TencentCloud\Monitor\V20180724\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteGrafanaNotificationChannel请求参数结构体
 *
 * @method string getInstanceId() 获取<p>Grafana 实例 ID，例如：grafana-abcdefgh</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>Grafana 实例 ID，例如：grafana-abcdefgh</p>
 * @method array getChannelIDs() 获取<p>通道 ID 数组</p><p>通过 DescribeGrafanaChannels 获取</p>
 * @method void setChannelIDs(array $ChannelIDs) 设置<p>通道 ID 数组</p><p>通过 DescribeGrafanaChannels 获取</p>
 * @method array getChannelIds() 获取<p>通道 ID 数组</p><p>通过 DescribeGrafanaChannels 获取</p>
 * @method void setChannelIds(array $ChannelIds) 设置<p>通道 ID 数组</p><p>通过 DescribeGrafanaChannels 获取</p>
 */
class DeleteGrafanaNotificationChannelRequest extends AbstractModel
{
    /**
     * @var string <p>Grafana 实例 ID，例如：grafana-abcdefgh</p>
     */
    public $InstanceId;

    /**
     * @var array <p>通道 ID 数组</p><p>通过 DescribeGrafanaChannels 获取</p>
     * @deprecated
     */
    public $ChannelIDs;

    /**
     * @var array <p>通道 ID 数组</p><p>通过 DescribeGrafanaChannels 获取</p>
     */
    public $ChannelIds;

    /**
     * @param string $InstanceId <p>Grafana 实例 ID，例如：grafana-abcdefgh</p>
     * @param array $ChannelIDs <p>通道 ID 数组</p><p>通过 DescribeGrafanaChannels 获取</p>
     * @param array $ChannelIds <p>通道 ID 数组</p><p>通过 DescribeGrafanaChannels 获取</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("ChannelIDs",$param) and $param["ChannelIDs"] !== null) {
            $this->ChannelIDs = $param["ChannelIDs"];
        }

        if (array_key_exists("ChannelIds",$param) and $param["ChannelIds"] !== null) {
            $this->ChannelIds = $param["ChannelIds"];
        }
    }
}
