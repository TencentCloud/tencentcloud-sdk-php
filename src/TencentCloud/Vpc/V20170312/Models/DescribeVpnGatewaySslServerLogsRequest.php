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
namespace TencentCloud\Vpc\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeVpnGatewaySslServerLogs请求参数结构体
 *
 * @method string getSslVpnServerId() 获取<p>SSL-VPN-SERVER实例ID。形如：vpns-f49l6u0z。</p>
 * @method void setSslVpnServerId(string $SslVpnServerId) 设置<p>SSL-VPN-SERVER实例ID。形如：vpns-f49l6u0z。</p>
 * @method integer getStartTime() 获取<p>查询SSL-VPN-SERVER日志的开始时间；查询的起始时间，Unix 时间戳，单位：毫秒（ms）。</p>
 * @method void setStartTime(integer $StartTime) 设置<p>查询SSL-VPN-SERVER日志的开始时间；查询的起始时间，Unix 时间戳，单位：毫秒（ms）。</p>
 * @method integer getEndTime() 获取<p>查询SSL-VPN-SERVER日志的结束时间；Unix 时间戳，单位：毫秒（ms）u200b，需晚于 StartTime。</p>
 * @method void setEndTime(integer $EndTime) 设置<p>查询SSL-VPN-SERVER日志的结束时间；Unix 时间戳，单位：毫秒（ms）u200b，需晚于 StartTime。</p>
 * @method integer getOffset() 获取<p>偏移量</p>
 * @method void setOffset(integer $Offset) 设置<p>偏移量</p>
 * @method integer getLimit() 获取<p>请求对象个数</p>
 * @method void setLimit(integer $Limit) 设置<p>请求对象个数</p>
 * @method string getTimezone() 获取<p>时区信息，IANA 时区格式</p><p>默认值：Asia/Shanghai</p>
 * @method void setTimezone(string $Timezone) 设置<p>时区信息，IANA 时区格式</p><p>默认值：Asia/Shanghai</p>
 */
class DescribeVpnGatewaySslServerLogsRequest extends AbstractModel
{
    /**
     * @var string <p>SSL-VPN-SERVER实例ID。形如：vpns-f49l6u0z。</p>
     */
    public $SslVpnServerId;

    /**
     * @var integer <p>查询SSL-VPN-SERVER日志的开始时间；查询的起始时间，Unix 时间戳，单位：毫秒（ms）。</p>
     */
    public $StartTime;

    /**
     * @var integer <p>查询SSL-VPN-SERVER日志的结束时间；Unix 时间戳，单位：毫秒（ms）u200b，需晚于 StartTime。</p>
     */
    public $EndTime;

    /**
     * @var integer <p>偏移量</p>
     */
    public $Offset;

    /**
     * @var integer <p>请求对象个数</p>
     */
    public $Limit;

    /**
     * @var string <p>时区信息，IANA 时区格式</p><p>默认值：Asia/Shanghai</p>
     */
    public $Timezone;

    /**
     * @param string $SslVpnServerId <p>SSL-VPN-SERVER实例ID。形如：vpns-f49l6u0z。</p>
     * @param integer $StartTime <p>查询SSL-VPN-SERVER日志的开始时间；查询的起始时间，Unix 时间戳，单位：毫秒（ms）。</p>
     * @param integer $EndTime <p>查询SSL-VPN-SERVER日志的结束时间；Unix 时间戳，单位：毫秒（ms）u200b，需晚于 StartTime。</p>
     * @param integer $Offset <p>偏移量</p>
     * @param integer $Limit <p>请求对象个数</p>
     * @param string $Timezone <p>时区信息，IANA 时区格式</p><p>默认值：Asia/Shanghai</p>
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
        if (array_key_exists("SslVpnServerId",$param) and $param["SslVpnServerId"] !== null) {
            $this->SslVpnServerId = $param["SslVpnServerId"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Timezone",$param) and $param["Timezone"] !== null) {
            $this->Timezone = $param["Timezone"];
        }
    }
}
