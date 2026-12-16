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
namespace TencentCloud\Iotexplorer\V20190423\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteCloudStorageVideo请求参数结构体
 *
 * @method string getProductId() 获取<p>产品id</p>
 * @method void setProductId(string $ProductId) 设置<p>产品id</p>
 * @method string getDeviceName() 获取<p>设备名</p>
 * @method void setDeviceName(string $DeviceName) 设置<p>设备名</p>
 * @method string getStartTime() 获取<p>指定删除视频的开始时间</p><p>参数格式：秒级时间戳</p>
 * @method void setStartTime(string $StartTime) 设置<p>指定删除视频的开始时间</p><p>参数格式：秒级时间戳</p>
 * @method string getEndTime() 获取<p>指定删除视频的结束时间</p><p>参数格式：秒级时间戳</p>
 * @method void setEndTime(string $EndTime) 设置<p>指定删除视频的结束时间</p><p>参数格式：秒级时间戳</p>
 * @method string getChannelId() 获取<p>通道id</p>
 * @method void setChannelId(string $ChannelId) 设置<p>通道id</p>
 * @method string getFileId() 获取<p>视频fileId,与时间范围(StartTIme/EndTime)二选一</p>
 * @method void setFileId(string $FileId) 设置<p>视频fileId,与时间范围(StartTIme/EndTime)二选一</p>
 */
class DeleteCloudStorageVideoRequest extends AbstractModel
{
    /**
     * @var string <p>产品id</p>
     */
    public $ProductId;

    /**
     * @var string <p>设备名</p>
     */
    public $DeviceName;

    /**
     * @var string <p>指定删除视频的开始时间</p><p>参数格式：秒级时间戳</p>
     */
    public $StartTime;

    /**
     * @var string <p>指定删除视频的结束时间</p><p>参数格式：秒级时间戳</p>
     */
    public $EndTime;

    /**
     * @var string <p>通道id</p>
     */
    public $ChannelId;

    /**
     * @var string <p>视频fileId,与时间范围(StartTIme/EndTime)二选一</p>
     */
    public $FileId;

    /**
     * @param string $ProductId <p>产品id</p>
     * @param string $DeviceName <p>设备名</p>
     * @param string $StartTime <p>指定删除视频的开始时间</p><p>参数格式：秒级时间戳</p>
     * @param string $EndTime <p>指定删除视频的结束时间</p><p>参数格式：秒级时间戳</p>
     * @param string $ChannelId <p>通道id</p>
     * @param string $FileId <p>视频fileId,与时间范围(StartTIme/EndTime)二选一</p>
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
        if (array_key_exists("ProductId",$param) and $param["ProductId"] !== null) {
            $this->ProductId = $param["ProductId"];
        }

        if (array_key_exists("DeviceName",$param) and $param["DeviceName"] !== null) {
            $this->DeviceName = $param["DeviceName"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("ChannelId",$param) and $param["ChannelId"] !== null) {
            $this->ChannelId = $param["ChannelId"];
        }

        if (array_key_exists("FileId",$param) and $param["FileId"] !== null) {
            $this->FileId = $param["FileId"];
        }
    }
}
