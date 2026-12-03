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
 * 镜像 CLS TopicExtendInfo（日志主题扩展信息）
 *
 * @method ClsAnonymousInfo getAnonymousAccess() 获取日志主题免鉴权配置信息
 * @method void setAnonymousAccess(ClsAnonymousInfo $AnonymousAccess) 设置日志主题免鉴权配置信息
 */
class ClsTopicExtendInfo extends AbstractModel
{
    /**
     * @var ClsAnonymousInfo 日志主题免鉴权配置信息
     */
    public $AnonymousAccess;

    /**
     * @param ClsAnonymousInfo $AnonymousAccess 日志主题免鉴权配置信息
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
        if (array_key_exists("AnonymousAccess",$param) and $param["AnonymousAccess"] !== null) {
            $this->AnonymousAccess = new ClsAnonymousInfo();
            $this->AnonymousAccess->deserialize($param["AnonymousAccess"]);
        }
    }
}
