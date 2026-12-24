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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyPGRealtimeSettings请求参数结构体
 *
 * @method string getEnvId() 获取<p>云开发环境ID</p>
 * @method void setEnvId(string $EnvId) 设置<p>云开发环境ID</p>
 * @method boolean getSuspend() 获取<p>挂起租户。<b>全局生效</b>(所有节点):设为 true 时立即断开该租户全部在线 WebSocket 连接,拒绝新连接(HTTP 403 <code>Realtime was disabled for this tenant</code>),并禁用服务端广播 API。设为 false 恢复。任何 suspend 值的变化都会触发一次断连(客户端需重连)。</p>
 * @method void setSuspend(boolean $Suspend) 设置<p>挂起租户。<b>全局生效</b>(所有节点):设为 true 时立即断开该租户全部在线 WebSocket 连接,拒绝新连接(HTTP 403 <code>Realtime was disabled for this tenant</code>),并禁用服务端广播 API。设为 false 恢复。任何 suspend 值的变化都会触发一次断连(客户端需重连)。</p>
 * @method boolean getPrivateOnly() 获取<p>仅允许 private 频道。设为 true 后,客户端无法 join 带 <code>public:</code> 前缀的频道(全部走 <code>private:</code> 前缀 + RLS 鉴权)。</p><p>默认值：false</p>
 * @method void setPrivateOnly(boolean $PrivateOnly) 设置<p>仅允许 private 频道。设为 true 后,客户端无法 join 带 <code>public:</code> 前缀的频道(全部走 <code>private:</code> 前缀 + RLS 鉴权)。</p><p>默认值：false</p>
 * @method boolean getPresenceEnabled() 获取<p>presence 总开关。设为 false 时客户端对频道的 presence join 请求被拒绝。</p>
 * @method void setPresenceEnabled(boolean $PresenceEnabled) 设置<p>presence 总开关。设为 false 时客户端对频道的 presence join 请求被拒绝。</p>
 * @method integer getMaxConcurrentUsers() 获取<p>租户最大并发用户数(按用户统计,同一用户多连接合并计数)。超限时新连接被拒。</p>
 * @method void setMaxConcurrentUsers(integer $MaxConcurrentUsers) 设置<p>租户最大并发用户数(按用户统计,同一用户多连接合并计数)。超限时新连接被拒。</p>
 * @method integer getMaxEventsPerSecond() 获取<p>每秒最大事件数(所有客户端 broadcast 事件计数总和)。超限返回 <code>RealtimeSubscribeConflictError</code> / 429 限流。</p>
 * @method void setMaxEventsPerSecond(integer $MaxEventsPerSecond) 设置<p>每秒最大事件数(所有客户端 broadcast 事件计数总和)。超限返回 <code>RealtimeSubscribeConflictError</code> / 429 限流。</p>
 * @method integer getMaxJoinsPerSecond() 获取<p>每秒最大 join 数。超限新 join 被限流</p>
 * @method void setMaxJoinsPerSecond(integer $MaxJoinsPerSecond) 设置<p>每秒最大 join 数。超限新 join 被限流</p>
 * @method integer getMaxBytesPerSecond() 获取<p>每秒最大消息字节数(所有广播负载流量)。超限消息被拒。</p>
 * @method void setMaxBytesPerSecond(integer $MaxBytesPerSecond) 设置<p>每秒最大消息字节数(所有广播负载流量)。超限消息被拒。</p>
 * @method integer getMaxChannelsPerClient() 获取<p>单客户端最大频道数。超限时该客户端无法 join 更多频道。</p>
 * @method void setMaxChannelsPerClient(integer $MaxChannelsPerClient) 设置<p>单客户端最大频道数。超限时该客户端无法 join 更多频道。</p>
 * @method integer getMaxPresenceEventsPerSecond() 获取<p>每秒最大 presence 事件数(所有客户端 track/untrack 计数总和)。超限 presence 变更被拒。</p>
 * @method void setMaxPresenceEventsPerSecond(integer $MaxPresenceEventsPerSecond) 设置<p>每秒最大 presence 事件数(所有客户端 track/untrack 计数总和)。超限 presence 变更被拒。</p>
 * @method integer getMaxPayloadSizeInKB() 获取<p>单条消息最大负载(KB)。超限消息被拒。</p>
 * @method void setMaxPayloadSizeInKB(integer $MaxPayloadSizeInKB) 设置<p>单条消息最大负载(KB)。超限消息被拒。</p>
 * @method integer getConnectionPool() 获取<p>户数据库连接池大小(供 RLS 鉴权查询使用)。每个客户端 join 需从池中借用一个连接执行鉴权查询,池满时 join 排队(表现为 join 延迟上升)。高并发 join(重连风暴)场景为瓶颈点,可按 join 峰值速率与鉴权耗时的乘积估算调大。</p>
 * @method void setConnectionPool(integer $ConnectionPool) 设置<p>户数据库连接池大小(供 RLS 鉴权查询使用)。每个客户端 join 需从池中借用一个连接执行鉴权查询,池满时 join 排队(表现为 join 延迟上升)。高并发 join(重连风暴)场景为瓶颈点,可按 join 峰值速率与鉴权耗时的乘积估算调大。</p>
 * @method integer getPostgresChangesPool() 获取<p>CDC(postgres_changes)专用数据库连接池大小,与广播/鉴权池隔离。影响 postgres_changes 订阅的读写与轮询吞吐。</p>
 * @method void setPostgresChangesPool(integer $PostgresChangesPool) 设置<p>CDC(postgres_changes)专用数据库连接池大小,与广播/鉴权池隔离。影响 postgres_changes 订阅的读写与轮询吞吐。</p>
 */
class ModifyPGRealtimeSettingsRequest extends AbstractModel
{
    /**
     * @var string <p>云开发环境ID</p>
     */
    public $EnvId;

    /**
     * @var boolean <p>挂起租户。<b>全局生效</b>(所有节点):设为 true 时立即断开该租户全部在线 WebSocket 连接,拒绝新连接(HTTP 403 <code>Realtime was disabled for this tenant</code>),并禁用服务端广播 API。设为 false 恢复。任何 suspend 值的变化都会触发一次断连(客户端需重连)。</p>
     */
    public $Suspend;

    /**
     * @var boolean <p>仅允许 private 频道。设为 true 后,客户端无法 join 带 <code>public:</code> 前缀的频道(全部走 <code>private:</code> 前缀 + RLS 鉴权)。</p><p>默认值：false</p>
     */
    public $PrivateOnly;

    /**
     * @var boolean <p>presence 总开关。设为 false 时客户端对频道的 presence join 请求被拒绝。</p>
     */
    public $PresenceEnabled;

    /**
     * @var integer <p>租户最大并发用户数(按用户统计,同一用户多连接合并计数)。超限时新连接被拒。</p>
     */
    public $MaxConcurrentUsers;

    /**
     * @var integer <p>每秒最大事件数(所有客户端 broadcast 事件计数总和)。超限返回 <code>RealtimeSubscribeConflictError</code> / 429 限流。</p>
     */
    public $MaxEventsPerSecond;

    /**
     * @var integer <p>每秒最大 join 数。超限新 join 被限流</p>
     */
    public $MaxJoinsPerSecond;

    /**
     * @var integer <p>每秒最大消息字节数(所有广播负载流量)。超限消息被拒。</p>
     */
    public $MaxBytesPerSecond;

    /**
     * @var integer <p>单客户端最大频道数。超限时该客户端无法 join 更多频道。</p>
     */
    public $MaxChannelsPerClient;

    /**
     * @var integer <p>每秒最大 presence 事件数(所有客户端 track/untrack 计数总和)。超限 presence 变更被拒。</p>
     */
    public $MaxPresenceEventsPerSecond;

    /**
     * @var integer <p>单条消息最大负载(KB)。超限消息被拒。</p>
     */
    public $MaxPayloadSizeInKB;

    /**
     * @var integer <p>户数据库连接池大小(供 RLS 鉴权查询使用)。每个客户端 join 需从池中借用一个连接执行鉴权查询,池满时 join 排队(表现为 join 延迟上升)。高并发 join(重连风暴)场景为瓶颈点,可按 join 峰值速率与鉴权耗时的乘积估算调大。</p>
     */
    public $ConnectionPool;

    /**
     * @var integer <p>CDC(postgres_changes)专用数据库连接池大小,与广播/鉴权池隔离。影响 postgres_changes 订阅的读写与轮询吞吐。</p>
     */
    public $PostgresChangesPool;

    /**
     * @param string $EnvId <p>云开发环境ID</p>
     * @param boolean $Suspend <p>挂起租户。<b>全局生效</b>(所有节点):设为 true 时立即断开该租户全部在线 WebSocket 连接,拒绝新连接(HTTP 403 <code>Realtime was disabled for this tenant</code>),并禁用服务端广播 API。设为 false 恢复。任何 suspend 值的变化都会触发一次断连(客户端需重连)。</p>
     * @param boolean $PrivateOnly <p>仅允许 private 频道。设为 true 后,客户端无法 join 带 <code>public:</code> 前缀的频道(全部走 <code>private:</code> 前缀 + RLS 鉴权)。</p><p>默认值：false</p>
     * @param boolean $PresenceEnabled <p>presence 总开关。设为 false 时客户端对频道的 presence join 请求被拒绝。</p>
     * @param integer $MaxConcurrentUsers <p>租户最大并发用户数(按用户统计,同一用户多连接合并计数)。超限时新连接被拒。</p>
     * @param integer $MaxEventsPerSecond <p>每秒最大事件数(所有客户端 broadcast 事件计数总和)。超限返回 <code>RealtimeSubscribeConflictError</code> / 429 限流。</p>
     * @param integer $MaxJoinsPerSecond <p>每秒最大 join 数。超限新 join 被限流</p>
     * @param integer $MaxBytesPerSecond <p>每秒最大消息字节数(所有广播负载流量)。超限消息被拒。</p>
     * @param integer $MaxChannelsPerClient <p>单客户端最大频道数。超限时该客户端无法 join 更多频道。</p>
     * @param integer $MaxPresenceEventsPerSecond <p>每秒最大 presence 事件数(所有客户端 track/untrack 计数总和)。超限 presence 变更被拒。</p>
     * @param integer $MaxPayloadSizeInKB <p>单条消息最大负载(KB)。超限消息被拒。</p>
     * @param integer $ConnectionPool <p>户数据库连接池大小(供 RLS 鉴权查询使用)。每个客户端 join 需从池中借用一个连接执行鉴权查询,池满时 join 排队(表现为 join 延迟上升)。高并发 join(重连风暴)场景为瓶颈点,可按 join 峰值速率与鉴权耗时的乘积估算调大。</p>
     * @param integer $PostgresChangesPool <p>CDC(postgres_changes)专用数据库连接池大小,与广播/鉴权池隔离。影响 postgres_changes 订阅的读写与轮询吞吐。</p>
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
        if (array_key_exists("EnvId",$param) and $param["EnvId"] !== null) {
            $this->EnvId = $param["EnvId"];
        }

        if (array_key_exists("Suspend",$param) and $param["Suspend"] !== null) {
            $this->Suspend = $param["Suspend"];
        }

        if (array_key_exists("PrivateOnly",$param) and $param["PrivateOnly"] !== null) {
            $this->PrivateOnly = $param["PrivateOnly"];
        }

        if (array_key_exists("PresenceEnabled",$param) and $param["PresenceEnabled"] !== null) {
            $this->PresenceEnabled = $param["PresenceEnabled"];
        }

        if (array_key_exists("MaxConcurrentUsers",$param) and $param["MaxConcurrentUsers"] !== null) {
            $this->MaxConcurrentUsers = $param["MaxConcurrentUsers"];
        }

        if (array_key_exists("MaxEventsPerSecond",$param) and $param["MaxEventsPerSecond"] !== null) {
            $this->MaxEventsPerSecond = $param["MaxEventsPerSecond"];
        }

        if (array_key_exists("MaxJoinsPerSecond",$param) and $param["MaxJoinsPerSecond"] !== null) {
            $this->MaxJoinsPerSecond = $param["MaxJoinsPerSecond"];
        }

        if (array_key_exists("MaxBytesPerSecond",$param) and $param["MaxBytesPerSecond"] !== null) {
            $this->MaxBytesPerSecond = $param["MaxBytesPerSecond"];
        }

        if (array_key_exists("MaxChannelsPerClient",$param) and $param["MaxChannelsPerClient"] !== null) {
            $this->MaxChannelsPerClient = $param["MaxChannelsPerClient"];
        }

        if (array_key_exists("MaxPresenceEventsPerSecond",$param) and $param["MaxPresenceEventsPerSecond"] !== null) {
            $this->MaxPresenceEventsPerSecond = $param["MaxPresenceEventsPerSecond"];
        }

        if (array_key_exists("MaxPayloadSizeInKB",$param) and $param["MaxPayloadSizeInKB"] !== null) {
            $this->MaxPayloadSizeInKB = $param["MaxPayloadSizeInKB"];
        }

        if (array_key_exists("ConnectionPool",$param) and $param["ConnectionPool"] !== null) {
            $this->ConnectionPool = $param["ConnectionPool"];
        }

        if (array_key_exists("PostgresChangesPool",$param) and $param["PostgresChangesPool"] !== null) {
            $this->PostgresChangesPool = $param["PostgresChangesPool"];
        }
    }
}
