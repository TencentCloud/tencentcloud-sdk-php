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
namespace TencentCloud\Alb\V20251030\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 转发规则CORS跨域配置
 *
 * @method array getAllowOrigin() 获取<p>允许的访问来源列表，支持*或单个或多个值，单个值需以http://或https://开头</p>
 * @method void setAllowOrigin(array $AllowOrigin) 设置<p>允许的访问来源列表，支持*或单个或多个值，单个值需以http://或https://开头</p>
 * @method array getAllowMethods() 获取<p>允许的 HTTP 方法，取值：GET，POST，PUT，DELETE，HEAD，OPTIONS，PATCH。</p>
 * @method void setAllowMethods(array $AllowMethods) 设置<p>允许的 HTTP 方法，取值：GET，POST，PUT，DELETE，HEAD，OPTIONS，PATCH。</p>
 * @method array getAllowHeaders() 获取<p>允许跨域的Header列表，支持*或单个、多个值，单个值允许大小写字母、数字，不在首尾的下划线（_）和短划线（-），最大长度 32 个字符</p>
 * @method void setAllowHeaders(array $AllowHeaders) 设置<p>允许跨域的Header列表，支持*或单个、多个值，单个值允许大小写字母、数字，不在首尾的下划线（_）和短划线（-），最大长度 32 个字符</p>
 * @method array getExposeHeaders() 获取<p>允许暴露的 Header，支持*或单个或多个值，单个值允许大小写字母、数字，不在首尾的下划线（_）和短划线（-），最大长度32 个字符</p>
 * @method void setExposeHeaders(array $ExposeHeaders) 设置<p>允许暴露的 Header，支持*或单个或多个值，单个值允许大小写字母、数字，不在首尾的下划线（_）和短划线（-），最大长度32 个字符</p>
 * @method string getAllowCredentials() 获取<p>否允许携带凭证信息。</p><p>枚举值：</p><ul><li>on： 是</li><li>off： 否</li></ul>
 * @method void setAllowCredentials(string $AllowCredentials) 设置<p>否允许携带凭证信息。</p><p>枚举值：</p><ul><li>on： 是</li><li>off： 否</li></ul>
 * @method integer getMaxAge() 获取<p>预检请求最大缓存时间</p><p>取值范围：[0, 2592000]</p><p>单位：秒</p>
 * @method void setMaxAge(integer $MaxAge) 设置<p>预检请求最大缓存时间</p><p>取值范围：[0, 2592000]</p><p>单位：秒</p>
 */
class CorsConfig extends AbstractModel
{
    /**
     * @var array <p>允许的访问来源列表，支持*或单个或多个值，单个值需以http://或https://开头</p>
     */
    public $AllowOrigin;

    /**
     * @var array <p>允许的 HTTP 方法，取值：GET，POST，PUT，DELETE，HEAD，OPTIONS，PATCH。</p>
     */
    public $AllowMethods;

    /**
     * @var array <p>允许跨域的Header列表，支持*或单个、多个值，单个值允许大小写字母、数字，不在首尾的下划线（_）和短划线（-），最大长度 32 个字符</p>
     */
    public $AllowHeaders;

    /**
     * @var array <p>允许暴露的 Header，支持*或单个或多个值，单个值允许大小写字母、数字，不在首尾的下划线（_）和短划线（-），最大长度32 个字符</p>
     */
    public $ExposeHeaders;

    /**
     * @var string <p>否允许携带凭证信息。</p><p>枚举值：</p><ul><li>on： 是</li><li>off： 否</li></ul>
     */
    public $AllowCredentials;

    /**
     * @var integer <p>预检请求最大缓存时间</p><p>取值范围：[0, 2592000]</p><p>单位：秒</p>
     */
    public $MaxAge;

    /**
     * @param array $AllowOrigin <p>允许的访问来源列表，支持*或单个或多个值，单个值需以http://或https://开头</p>
     * @param array $AllowMethods <p>允许的 HTTP 方法，取值：GET，POST，PUT，DELETE，HEAD，OPTIONS，PATCH。</p>
     * @param array $AllowHeaders <p>允许跨域的Header列表，支持*或单个、多个值，单个值允许大小写字母、数字，不在首尾的下划线（_）和短划线（-），最大长度 32 个字符</p>
     * @param array $ExposeHeaders <p>允许暴露的 Header，支持*或单个或多个值，单个值允许大小写字母、数字，不在首尾的下划线（_）和短划线（-），最大长度32 个字符</p>
     * @param string $AllowCredentials <p>否允许携带凭证信息。</p><p>枚举值：</p><ul><li>on： 是</li><li>off： 否</li></ul>
     * @param integer $MaxAge <p>预检请求最大缓存时间</p><p>取值范围：[0, 2592000]</p><p>单位：秒</p>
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
        if (array_key_exists("AllowOrigin",$param) and $param["AllowOrigin"] !== null) {
            $this->AllowOrigin = $param["AllowOrigin"];
        }

        if (array_key_exists("AllowMethods",$param) and $param["AllowMethods"] !== null) {
            $this->AllowMethods = $param["AllowMethods"];
        }

        if (array_key_exists("AllowHeaders",$param) and $param["AllowHeaders"] !== null) {
            $this->AllowHeaders = $param["AllowHeaders"];
        }

        if (array_key_exists("ExposeHeaders",$param) and $param["ExposeHeaders"] !== null) {
            $this->ExposeHeaders = $param["ExposeHeaders"];
        }

        if (array_key_exists("AllowCredentials",$param) and $param["AllowCredentials"] !== null) {
            $this->AllowCredentials = $param["AllowCredentials"];
        }

        if (array_key_exists("MaxAge",$param) and $param["MaxAge"] !== null) {
            $this->MaxAge = $param["MaxAge"];
        }
    }
}
