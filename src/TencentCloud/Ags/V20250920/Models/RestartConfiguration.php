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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 沙箱自动重启配置，用于设置最大重启次数、重启计数重置间隔和最大基础退避间隔。各字段均为可选，启动实例时按字段覆盖工具配置；未指定的字段继承工具配置或使用服务默认策略。仅在重启策略允许自动重启时生效。
 *
 * @method integer getMaxRestarts() 获取<p>业务容器连续异常时允许的最大自动重启次数</p><p>取值范围：[0, 2147483647]</p><p>默认值：5</p><p>0 表示不限次数。启动实例时优先继承工具配置。显式启用自动重启且实例和工具均未设置此项时，默认最多重启 5 次。每次判断是否重启前，若距上次记录的重启时间已达到 StableDurationSeconds，则先将重启计数清零。</p>
 * @method void setMaxRestarts(integer $MaxRestarts) 设置<p>业务容器连续异常时允许的最大自动重启次数</p><p>取值范围：[0, 2147483647]</p><p>默认值：5</p><p>0 表示不限次数。启动实例时优先继承工具配置。显式启用自动重启且实例和工具均未设置此项时，默认最多重启 5 次。每次判断是否重启前，若距上次记录的重启时间已达到 StableDurationSeconds，则先将重启计数清零。</p>
 * @method integer getStableDurationSeconds() 获取<p>自动重启计数的重置间隔</p><p>取值范围：[1, 2147483647]</p><p>单位：秒</p><p>判断是否重启时，若距上次记录的重启时间已达到该间隔，则先将重启计数清零。此间隔按经过的时间计算，不要求期间每次探测都成功。实例和工具均未设置时，使用运行节点的配置。</p>
 * @method void setStableDurationSeconds(integer $StableDurationSeconds) 设置<p>自动重启计数的重置间隔</p><p>取值范围：[1, 2147483647]</p><p>单位：秒</p><p>判断是否重启时，若距上次记录的重启时间已达到该间隔，则先将重启计数清零。此间隔按经过的时间计算，不要求期间每次探测都成功。实例和工具均未设置时，使用运行节点的配置。</p>
 * @method integer getMaxIntervalSeconds() 获取<p>连续自动重启时基础退避间隔的上限</p><p>取值范围：[1, 2147483647]</p><p>单位：秒</p><p>该上限在加入随机抖动前生效，实际等待时间可能超过该值。初始退避间隔由运行节点配置决定，不受该上限限制。首次重启前若没有历史重启记录，无需等待退避间隔。实例和工具均未设置时，使用运行节点的配置。</p>
 * @method void setMaxIntervalSeconds(integer $MaxIntervalSeconds) 设置<p>连续自动重启时基础退避间隔的上限</p><p>取值范围：[1, 2147483647]</p><p>单位：秒</p><p>该上限在加入随机抖动前生效，实际等待时间可能超过该值。初始退避间隔由运行节点配置决定，不受该上限限制。首次重启前若没有历史重启记录，无需等待退避间隔。实例和工具均未设置时，使用运行节点的配置。</p>
 */
class RestartConfiguration extends AbstractModel
{
    /**
     * @var integer <p>业务容器连续异常时允许的最大自动重启次数</p><p>取值范围：[0, 2147483647]</p><p>默认值：5</p><p>0 表示不限次数。启动实例时优先继承工具配置。显式启用自动重启且实例和工具均未设置此项时，默认最多重启 5 次。每次判断是否重启前，若距上次记录的重启时间已达到 StableDurationSeconds，则先将重启计数清零。</p>
     */
    public $MaxRestarts;

    /**
     * @var integer <p>自动重启计数的重置间隔</p><p>取值范围：[1, 2147483647]</p><p>单位：秒</p><p>判断是否重启时，若距上次记录的重启时间已达到该间隔，则先将重启计数清零。此间隔按经过的时间计算，不要求期间每次探测都成功。实例和工具均未设置时，使用运行节点的配置。</p>
     */
    public $StableDurationSeconds;

    /**
     * @var integer <p>连续自动重启时基础退避间隔的上限</p><p>取值范围：[1, 2147483647]</p><p>单位：秒</p><p>该上限在加入随机抖动前生效，实际等待时间可能超过该值。初始退避间隔由运行节点配置决定，不受该上限限制。首次重启前若没有历史重启记录，无需等待退避间隔。实例和工具均未设置时，使用运行节点的配置。</p>
     */
    public $MaxIntervalSeconds;

    /**
     * @param integer $MaxRestarts <p>业务容器连续异常时允许的最大自动重启次数</p><p>取值范围：[0, 2147483647]</p><p>默认值：5</p><p>0 表示不限次数。启动实例时优先继承工具配置。显式启用自动重启且实例和工具均未设置此项时，默认最多重启 5 次。每次判断是否重启前，若距上次记录的重启时间已达到 StableDurationSeconds，则先将重启计数清零。</p>
     * @param integer $StableDurationSeconds <p>自动重启计数的重置间隔</p><p>取值范围：[1, 2147483647]</p><p>单位：秒</p><p>判断是否重启时，若距上次记录的重启时间已达到该间隔，则先将重启计数清零。此间隔按经过的时间计算，不要求期间每次探测都成功。实例和工具均未设置时，使用运行节点的配置。</p>
     * @param integer $MaxIntervalSeconds <p>连续自动重启时基础退避间隔的上限</p><p>取值范围：[1, 2147483647]</p><p>单位：秒</p><p>该上限在加入随机抖动前生效，实际等待时间可能超过该值。初始退避间隔由运行节点配置决定，不受该上限限制。首次重启前若没有历史重启记录，无需等待退避间隔。实例和工具均未设置时，使用运行节点的配置。</p>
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
        if (array_key_exists("MaxRestarts",$param) and $param["MaxRestarts"] !== null) {
            $this->MaxRestarts = $param["MaxRestarts"];
        }

        if (array_key_exists("StableDurationSeconds",$param) and $param["StableDurationSeconds"] !== null) {
            $this->StableDurationSeconds = $param["StableDurationSeconds"];
        }

        if (array_key_exists("MaxIntervalSeconds",$param) and $param["MaxIntervalSeconds"] !== null) {
            $this->MaxIntervalSeconds = $param["MaxIntervalSeconds"];
        }
    }
}
