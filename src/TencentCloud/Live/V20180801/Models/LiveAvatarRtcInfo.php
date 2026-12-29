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
namespace TencentCloud\Live\V20180801\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 实时数字人RTC信息
 *
 * @method string getProvider() 获取<p>RTC供应商</p><p>trtc / artc / agora / volcengine</p>
 * @method void setProvider(string $Provider) 设置<p>RTC供应商</p><p>trtc / artc / agora / volcengine</p>
 * @method string getAppId() 获取<p>RTC 应用 ID</p>
 * @method void setAppId(string $AppId) 设置<p>RTC 应用 ID</p>
 * @method string getChannelId() 获取<p>RTC 频道 ID（房间号）</p>
 * @method void setChannelId(string $ChannelId) 设置<p>RTC 频道 ID（房间号）</p>
 * @method string getUserId() 获取<p>结果流用户 ID</p>
 * @method void setUserId(string $UserId) 设置<p>结果流用户 ID</p>
 * @method string getToken() 获取<p>与 user_id 匹配的鉴权凭证</p>
 * @method void setToken(string $Token) 设置<p>与 user_id 匹配的鉴权凭证</p>
 * @method string getTokenExpireAt() 获取<p>秒级 Unix 过期时间</p>
 * @method void setTokenExpireAt(string $TokenExpireAt) 设置<p>秒级 Unix 过期时间</p>
 */
class LiveAvatarRtcInfo extends AbstractModel
{
    /**
     * @var string <p>RTC供应商</p><p>trtc / artc / agora / volcengine</p>
     */
    public $Provider;

    /**
     * @var string <p>RTC 应用 ID</p>
     */
    public $AppId;

    /**
     * @var string <p>RTC 频道 ID（房间号）</p>
     */
    public $ChannelId;

    /**
     * @var string <p>结果流用户 ID</p>
     */
    public $UserId;

    /**
     * @var string <p>与 user_id 匹配的鉴权凭证</p>
     */
    public $Token;

    /**
     * @var string <p>秒级 Unix 过期时间</p>
     */
    public $TokenExpireAt;

    /**
     * @param string $Provider <p>RTC供应商</p><p>trtc / artc / agora / volcengine</p>
     * @param string $AppId <p>RTC 应用 ID</p>
     * @param string $ChannelId <p>RTC 频道 ID（房间号）</p>
     * @param string $UserId <p>结果流用户 ID</p>
     * @param string $Token <p>与 user_id 匹配的鉴权凭证</p>
     * @param string $TokenExpireAt <p>秒级 Unix 过期时间</p>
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
        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("ChannelId",$param) and $param["ChannelId"] !== null) {
            $this->ChannelId = $param["ChannelId"];
        }

        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }

        if (array_key_exists("Token",$param) and $param["Token"] !== null) {
            $this->Token = $param["Token"];
        }

        if (array_key_exists("TokenExpireAt",$param) and $param["TokenExpireAt"] !== null) {
            $this->TokenExpireAt = $param["TokenExpireAt"];
        }
    }
}
