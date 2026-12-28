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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 推理服务的实例信息。
 *
 * @method string getInstanceId() 获取<p>实例 ID。</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例 ID。</p>
 * @method string getStatus() 获取<p>实例状态。</p><p>枚举值：</p><ul><li>Pending： 等待中；</li><li>Running： 运行中；</li><li>Succeeded： 成功结束；</li><li>Failed： 失败结束；</li><li>Unknown： 未知状态。</li></ul>
 * @method void setStatus(string $Status) 设置<p>实例状态。</p><p>枚举值：</p><ul><li>Pending： 等待中；</li><li>Running： 运行中；</li><li>Succeeded： 成功结束；</li><li>Failed： 失败结束；</li><li>Unknown： 未知状态。</li></ul>
 * @method string getCreateTime() 获取<p>创建时间。</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间。</p>
 */
class InferenceServiceInstance extends AbstractModel
{
    /**
     * @var string <p>实例 ID。</p>
     */
    public $InstanceId;

    /**
     * @var string <p>实例状态。</p><p>枚举值：</p><ul><li>Pending： 等待中；</li><li>Running： 运行中；</li><li>Succeeded： 成功结束；</li><li>Failed： 失败结束；</li><li>Unknown： 未知状态。</li></ul>
     */
    public $Status;

    /**
     * @var string <p>创建时间。</p>
     */
    public $CreateTime;

    /**
     * @param string $InstanceId <p>实例 ID。</p>
     * @param string $Status <p>实例状态。</p><p>枚举值：</p><ul><li>Pending： 等待中；</li><li>Running： 运行中；</li><li>Succeeded： 成功结束；</li><li>Failed： 失败结束；</li><li>Unknown： 未知状态。</li></ul>
     * @param string $CreateTime <p>创建时间。</p>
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

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }
    }
}
