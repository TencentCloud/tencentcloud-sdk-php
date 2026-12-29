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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 开发机调度策略
 *
 * @method string getPriorityClass() 获取<p>优先级，取值 p0~p9，p0 最高。只在 EnableQueue=true 时生效；不传就用资源组的默认优先级</p>
 * @method void setPriorityClass(string $PriorityClass) 设置<p>优先级，取值 p0~p9，p0 最高。只在 EnableQueue=true 时生效；不传就用资源组的默认优先级</p>
 * @method boolean getEnableQueue() 获取<p>资源组资源不足时是否排队。true：进入排队中（Pending）等待调度；false：直接失败。只支持包年包月，默认 false</p>
 * @method void setEnableQueue(boolean $EnableQueue) 设置<p>资源组资源不足时是否排队。true：进入排队中（Pending）等待调度；false：直接失败。只支持包年包月，默认 false</p>
 */
class NotebookSchedulePolicy extends AbstractModel
{
    /**
     * @var string <p>优先级，取值 p0~p9，p0 最高。只在 EnableQueue=true 时生效；不传就用资源组的默认优先级</p>
     */
    public $PriorityClass;

    /**
     * @var boolean <p>资源组资源不足时是否排队。true：进入排队中（Pending）等待调度；false：直接失败。只支持包年包月，默认 false</p>
     */
    public $EnableQueue;

    /**
     * @param string $PriorityClass <p>优先级，取值 p0~p9，p0 最高。只在 EnableQueue=true 时生效；不传就用资源组的默认优先级</p>
     * @param boolean $EnableQueue <p>资源组资源不足时是否排队。true：进入排队中（Pending）等待调度；false：直接失败。只支持包年包月，默认 false</p>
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
        if (array_key_exists("PriorityClass",$param) and $param["PriorityClass"] !== null) {
            $this->PriorityClass = $param["PriorityClass"];
        }

        if (array_key_exists("EnableQueue",$param) and $param["EnableQueue"] !== null) {
            $this->EnableQueue = $param["EnableQueue"];
        }
    }
}
