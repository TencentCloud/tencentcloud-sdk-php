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
namespace TencentCloud\Iss\V20230517\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeRecordPlaybackUrl请求参数结构体
 *
 * @method string getChannelId() 获取<p>设备通道ID</p>
 * @method void setChannelId(string $ChannelId) 设置<p>设备通道ID</p>
 * @method integer getStartTime() 获取<p>回放开始时间，UTC秒数，例如：1662114146，开始和结束时间段最长为一天，且不能跨天</p>
 * @method void setStartTime(integer $StartTime) 设置<p>回放开始时间，UTC秒数，例如：1662114146，开始和结束时间段最长为一天，且不能跨天</p>
 * @method integer getEndTime() 获取<p>回放结束时间，UTC秒数，例如：1662114246，开始和结束时间段最长为一天，且不能跨天</p>
 * @method void setEndTime(integer $EndTime) 设置<p>回放结束时间，UTC秒数，例如：1662114246，开始和结束时间段最长为一天，且不能跨天</p>
 * @method boolean getIsInternal() 获取<p>是否获取内网地址</p>
 * @method void setIsInternal(boolean $IsInternal) 设置<p>是否获取内网地址</p>
 * @method boolean getCorrectTimestamp() 获取<p>云录像回放时，是否需要开启时间戳矫正，主要解决时间戳反转、回退等问题导致无法播放</p>
 * @method void setCorrectTimestamp(boolean $CorrectTimestamp) 设置<p>云录像回放时，是否需要开启时间戳矫正，主要解决时间戳反转、回退等问题导致无法播放</p>
 * @method float getScale() 获取<p>播放倍速，仅对 flv 地址生效。可选值：0.25、0.5、1、2、4、8。不带默认是 1 倍速</p><p>默认值：1</p>
 * @method void setScale(float $Scale) 设置<p>播放倍速，仅对 flv 地址生效。可选值：0.25、0.5、1、2、4、8。不带默认是 1 倍速</p><p>默认值：1</p>
 */
class DescribeRecordPlaybackUrlRequest extends AbstractModel
{
    /**
     * @var string <p>设备通道ID</p>
     */
    public $ChannelId;

    /**
     * @var integer <p>回放开始时间，UTC秒数，例如：1662114146，开始和结束时间段最长为一天，且不能跨天</p>
     */
    public $StartTime;

    /**
     * @var integer <p>回放结束时间，UTC秒数，例如：1662114246，开始和结束时间段最长为一天，且不能跨天</p>
     */
    public $EndTime;

    /**
     * @var boolean <p>是否获取内网地址</p>
     */
    public $IsInternal;

    /**
     * @var boolean <p>云录像回放时，是否需要开启时间戳矫正，主要解决时间戳反转、回退等问题导致无法播放</p>
     */
    public $CorrectTimestamp;

    /**
     * @var float <p>播放倍速，仅对 flv 地址生效。可选值：0.25、0.5、1、2、4、8。不带默认是 1 倍速</p><p>默认值：1</p>
     */
    public $Scale;

    /**
     * @param string $ChannelId <p>设备通道ID</p>
     * @param integer $StartTime <p>回放开始时间，UTC秒数，例如：1662114146，开始和结束时间段最长为一天，且不能跨天</p>
     * @param integer $EndTime <p>回放结束时间，UTC秒数，例如：1662114246，开始和结束时间段最长为一天，且不能跨天</p>
     * @param boolean $IsInternal <p>是否获取内网地址</p>
     * @param boolean $CorrectTimestamp <p>云录像回放时，是否需要开启时间戳矫正，主要解决时间戳反转、回退等问题导致无法播放</p>
     * @param float $Scale <p>播放倍速，仅对 flv 地址生效。可选值：0.25、0.5、1、2、4、8。不带默认是 1 倍速</p><p>默认值：1</p>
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
        if (array_key_exists("ChannelId",$param) and $param["ChannelId"] !== null) {
            $this->ChannelId = $param["ChannelId"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("IsInternal",$param) and $param["IsInternal"] !== null) {
            $this->IsInternal = $param["IsInternal"];
        }

        if (array_key_exists("CorrectTimestamp",$param) and $param["CorrectTimestamp"] !== null) {
            $this->CorrectTimestamp = $param["CorrectTimestamp"];
        }

        if (array_key_exists("Scale",$param) and $param["Scale"] !== null) {
            $this->Scale = $param["Scale"];
        }
    }
}
