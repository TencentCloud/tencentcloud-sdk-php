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
 * 重启保留资源配置
 *
 * @method boolean getEnable() 获取<p>是否开启重启保留资源</p><p>默认值：false</p><p>开启后，任务自动重启时会为新任务保留原任务占用的节点资源，保留时长由 ReserveDurationInHours 指定；新任务开始调度后自动释放。</p>
 * @method void setEnable(boolean $Enable) 设置<p>是否开启重启保留资源</p><p>默认值：false</p><p>开启后，任务自动重启时会为新任务保留原任务占用的节点资源，保留时长由 ReserveDurationInHours 指定；新任务开始调度后自动释放。</p>
 * @method integer getReserveDurationInHours() 获取<p>重启保留资源的保留时长</p><p>取值范围：[1, 9999]</p><p>单位：小时</p><p>仅在 Enable 为 true 时生效；Enable 为 true 时该值必须大于 0。</p>
 * @method void setReserveDurationInHours(integer $ReserveDurationInHours) 设置<p>重启保留资源的保留时长</p><p>取值范围：[1, 9999]</p><p>单位：小时</p><p>仅在 Enable 为 true 时生效；Enable 为 true 时该值必须大于 0。</p>
 */
class ResourceReservationConfig extends AbstractModel
{
    /**
     * @var boolean <p>是否开启重启保留资源</p><p>默认值：false</p><p>开启后，任务自动重启时会为新任务保留原任务占用的节点资源，保留时长由 ReserveDurationInHours 指定；新任务开始调度后自动释放。</p>
     */
    public $Enable;

    /**
     * @var integer <p>重启保留资源的保留时长</p><p>取值范围：[1, 9999]</p><p>单位：小时</p><p>仅在 Enable 为 true 时生效；Enable 为 true 时该值必须大于 0。</p>
     */
    public $ReserveDurationInHours;

    /**
     * @param boolean $Enable <p>是否开启重启保留资源</p><p>默认值：false</p><p>开启后，任务自动重启时会为新任务保留原任务占用的节点资源，保留时长由 ReserveDurationInHours 指定；新任务开始调度后自动释放。</p>
     * @param integer $ReserveDurationInHours <p>重启保留资源的保留时长</p><p>取值范围：[1, 9999]</p><p>单位：小时</p><p>仅在 Enable 为 true 时生效；Enable 为 true 时该值必须大于 0。</p>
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
        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("ReserveDurationInHours",$param) and $param["ReserveDurationInHours"] !== null) {
            $this->ReserveDurationInHours = $param["ReserveDurationInHours"];
        }
    }
}
