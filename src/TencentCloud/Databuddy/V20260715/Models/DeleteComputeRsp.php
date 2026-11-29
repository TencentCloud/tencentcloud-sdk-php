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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 删除计算资源返回结果
 *
 * @method boolean getHasRunningTasks() 获取是否存在运行中的任务（强制删除场景下返回）
 * @method void setHasRunningTasks(boolean $HasRunningTasks) 设置是否存在运行中的任务（强制删除场景下返回）
 * @method boolean getStatus() 获取操作是否成功
 * @method void setStatus(boolean $Status) 设置操作是否成功
 */
class DeleteComputeRsp extends AbstractModel
{
    /**
     * @var boolean 是否存在运行中的任务（强制删除场景下返回）
     */
    public $HasRunningTasks;

    /**
     * @var boolean 操作是否成功
     */
    public $Status;

    /**
     * @param boolean $HasRunningTasks 是否存在运行中的任务（强制删除场景下返回）
     * @param boolean $Status 操作是否成功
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
        if (array_key_exists("HasRunningTasks",$param) and $param["HasRunningTasks"] !== null) {
            $this->HasRunningTasks = $param["HasRunningTasks"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
