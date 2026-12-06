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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Token Plan 企业版套餐调用明细项（字段与 CLS 日志对齐）
 *
 * @method string getUin() 获取<p>主账号 UIN。</p>
 * @method void setUin(string $Uin) 设置<p>主账号 UIN。</p>
 * @method string getModelName() 获取<p>模型名称。</p>
 * @method void setModelName(string $ModelName) 设置<p>模型名称。</p>
 * @method string getApiKeyId() 获取<p>APIKey ID。</p>
 * @method void setApiKeyId(string $ApiKeyId) 设置<p>APIKey ID。</p>
 * @method string getApiKeyName() 获取<p>APIKey 名称。</p>
 * @method void setApiKeyName(string $ApiKeyName) 设置<p>APIKey 名称。</p>
 * @method string getRequestId() 获取<p>请求 ID。</p>
 * @method void setRequestId(string $RequestId) 设置<p>请求 ID。</p>
 * @method string getRequestTime() 获取<p>请求时间（RFC3339 格式）。</p>
 * @method void setRequestTime(string $RequestTime) 设置<p>请求时间（RFC3339 格式）。</p>
 * @method integer getInputToken() 获取<p>输入 token 数。</p>
 * @method void setInputToken(integer $InputToken) 设置<p>输入 token 数。</p>
 * @method integer getCacheToken() 获取<p>缓存 token 数。</p>
 * @method void setCacheToken(integer $CacheToken) 设置<p>缓存 token 数。</p>
 * @method integer getOutputToken() 获取<p>输出 token 数。</p>
 * @method void setOutputToken(integer $OutputToken) 设置<p>输出 token 数。</p>
 * @method integer getTotalToken() 获取<p>总 token 数。</p>
 * @method void setTotalToken(integer $TotalToken) 设置<p>总 token 数。</p>
 * @method string getInputQuota() 获取<p>未命中缓存输入消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
 * @method void setInputQuota(string $InputQuota) 设置<p>未命中缓存输入消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
 * @method string getCacheQuota() 获取<p>缓存消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
 * @method void setCacheQuota(string $CacheQuota) 设置<p>缓存消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
 * @method string getOutputQuota() 获取<p>输出消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
 * @method void setOutputQuota(string $OutputQuota) 设置<p>输出消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
 * @method string getTotalQuota() 获取<p>总消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
 * @method void setTotalQuota(string $TotalQuota) 设置<p>总消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
 * @method string getProtocol() 获取<p>协议类型，如 /plan/v3/chat/completions</p>
 * @method void setProtocol(string $Protocol) 设置<p>协议类型，如 /plan/v3/chat/completions</p>
 * @method string getSessionId() 获取<p>客户端会话标识（X-Session-ID 原值，≤256 字节）</p>
 * @method void setSessionId(string $SessionId) 设置<p>客户端会话标识（X-Session-ID 原值，≤256 字节）</p>
 * @method string getCacheWrite5mQuota() 获取<p>写缓存（5 分钟 TTL）积分</p>
 * @method void setCacheWrite5mQuota(string $CacheWrite5mQuota) 设置<p>写缓存（5 分钟 TTL）积分</p>
 * @method string getCacheWrite1hQuota() 获取<p>写缓存（1 小时 TTL）积分</p>
 * @method void setCacheWrite1hQuota(string $CacheWrite1hQuota) 设置<p>写缓存（1 小时 TTL）积分</p>
 * @method integer getCacheWrite5mToken() 获取<p>写缓存（5 分钟 TTL）token 数。</p>
 * @method void setCacheWrite5mToken(integer $CacheWrite5mToken) 设置<p>写缓存（5 分钟 TTL）token 数。</p>
 * @method integer getCacheWrite1hToken() 获取<p>写缓存（1 小时 TTL）token 数。</p>
 * @method void setCacheWrite1hToken(integer $CacheWrite1hToken) 设置<p>写缓存（1 小时 TTL）token 数。</p>
 */
class UsageDetailItem extends AbstractModel
{
    /**
     * @var string <p>主账号 UIN。</p>
     */
    public $Uin;

    /**
     * @var string <p>模型名称。</p>
     */
    public $ModelName;

    /**
     * @var string <p>APIKey ID。</p>
     */
    public $ApiKeyId;

    /**
     * @var string <p>APIKey 名称。</p>
     */
    public $ApiKeyName;

    /**
     * @var string <p>请求 ID。</p>
     */
    public $RequestId;

    /**
     * @var string <p>请求时间（RFC3339 格式）。</p>
     */
    public $RequestTime;

    /**
     * @var integer <p>输入 token 数。</p>
     */
    public $InputToken;

    /**
     * @var integer <p>缓存 token 数。</p>
     */
    public $CacheToken;

    /**
     * @var integer <p>输出 token 数。</p>
     */
    public $OutputToken;

    /**
     * @var integer <p>总 token 数。</p>
     */
    public $TotalToken;

    /**
     * @var string <p>未命中缓存输入消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
     */
    public $InputQuota;

    /**
     * @var string <p>缓存消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
     */
    public $CacheQuota;

    /**
     * @var string <p>输出消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
     */
    public $OutputQuota;

    /**
     * @var string <p>总消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
     */
    public $TotalQuota;

    /**
     * @var string <p>协议类型，如 /plan/v3/chat/completions</p>
     */
    public $Protocol;

    /**
     * @var string <p>客户端会话标识（X-Session-ID 原值，≤256 字节）</p>
     */
    public $SessionId;

    /**
     * @var string <p>写缓存（5 分钟 TTL）积分</p>
     */
    public $CacheWrite5mQuota;

    /**
     * @var string <p>写缓存（1 小时 TTL）积分</p>
     */
    public $CacheWrite1hQuota;

    /**
     * @var integer <p>写缓存（5 分钟 TTL）token 数。</p>
     */
    public $CacheWrite5mToken;

    /**
     * @var integer <p>写缓存（1 小时 TTL）token 数。</p>
     */
    public $CacheWrite1hToken;

    /**
     * @param string $Uin <p>主账号 UIN。</p>
     * @param string $ModelName <p>模型名称。</p>
     * @param string $ApiKeyId <p>APIKey ID。</p>
     * @param string $ApiKeyName <p>APIKey 名称。</p>
     * @param string $RequestId <p>请求 ID。</p>
     * @param string $RequestTime <p>请求时间（RFC3339 格式）。</p>
     * @param integer $InputToken <p>输入 token 数。</p>
     * @param integer $CacheToken <p>缓存 token 数。</p>
     * @param integer $OutputToken <p>输出 token 数。</p>
     * @param integer $TotalToken <p>总 token 数。</p>
     * @param string $InputQuota <p>未命中缓存输入消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
     * @param string $CacheQuota <p>缓存消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
     * @param string $OutputQuota <p>输出消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
     * @param string $TotalQuota <p>总消耗额度。单位说明如下：</p><ul><li>套餐类型为专业套餐（enterprise），单位取值为积分；</li><li>套餐类型轻享套餐（enterprise-auto），单位取值为 token。</li></ul>
     * @param string $Protocol <p>协议类型，如 /plan/v3/chat/completions</p>
     * @param string $SessionId <p>客户端会话标识（X-Session-ID 原值，≤256 字节）</p>
     * @param string $CacheWrite5mQuota <p>写缓存（5 分钟 TTL）积分</p>
     * @param string $CacheWrite1hQuota <p>写缓存（1 小时 TTL）积分</p>
     * @param integer $CacheWrite5mToken <p>写缓存（5 分钟 TTL）token 数。</p>
     * @param integer $CacheWrite1hToken <p>写缓存（1 小时 TTL）token 数。</p>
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
        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("ApiKeyId",$param) and $param["ApiKeyId"] !== null) {
            $this->ApiKeyId = $param["ApiKeyId"];
        }

        if (array_key_exists("ApiKeyName",$param) and $param["ApiKeyName"] !== null) {
            $this->ApiKeyName = $param["ApiKeyName"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }

        if (array_key_exists("RequestTime",$param) and $param["RequestTime"] !== null) {
            $this->RequestTime = $param["RequestTime"];
        }

        if (array_key_exists("InputToken",$param) and $param["InputToken"] !== null) {
            $this->InputToken = $param["InputToken"];
        }

        if (array_key_exists("CacheToken",$param) and $param["CacheToken"] !== null) {
            $this->CacheToken = $param["CacheToken"];
        }

        if (array_key_exists("OutputToken",$param) and $param["OutputToken"] !== null) {
            $this->OutputToken = $param["OutputToken"];
        }

        if (array_key_exists("TotalToken",$param) and $param["TotalToken"] !== null) {
            $this->TotalToken = $param["TotalToken"];
        }

        if (array_key_exists("InputQuota",$param) and $param["InputQuota"] !== null) {
            $this->InputQuota = $param["InputQuota"];
        }

        if (array_key_exists("CacheQuota",$param) and $param["CacheQuota"] !== null) {
            $this->CacheQuota = $param["CacheQuota"];
        }

        if (array_key_exists("OutputQuota",$param) and $param["OutputQuota"] !== null) {
            $this->OutputQuota = $param["OutputQuota"];
        }

        if (array_key_exists("TotalQuota",$param) and $param["TotalQuota"] !== null) {
            $this->TotalQuota = $param["TotalQuota"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("SessionId",$param) and $param["SessionId"] !== null) {
            $this->SessionId = $param["SessionId"];
        }

        if (array_key_exists("CacheWrite5mQuota",$param) and $param["CacheWrite5mQuota"] !== null) {
            $this->CacheWrite5mQuota = $param["CacheWrite5mQuota"];
        }

        if (array_key_exists("CacheWrite1hQuota",$param) and $param["CacheWrite1hQuota"] !== null) {
            $this->CacheWrite1hQuota = $param["CacheWrite1hQuota"];
        }

        if (array_key_exists("CacheWrite5mToken",$param) and $param["CacheWrite5mToken"] !== null) {
            $this->CacheWrite5mToken = $param["CacheWrite5mToken"];
        }

        if (array_key_exists("CacheWrite1hToken",$param) and $param["CacheWrite1hToken"] !== null) {
            $this->CacheWrite1hToken = $param["CacheWrite1hToken"];
        }
    }
}
