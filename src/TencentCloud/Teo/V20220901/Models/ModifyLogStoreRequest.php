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
 * ModifyLogStore请求参数结构体
 *
 * @method string getZoneId() 获取<p>待修改的日志库所属站点 ID。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>待修改的日志库所属站点 ID。</p>
 * @method string getLogStoreId() 获取<p>待修改的日志库 ID 。</p>
 * @method void setLogStoreId(string $LogStoreId) 设置<p>待修改的日志库 ID 。</p>
 * @method integer getRetentionDays() 获取<p>日志库内日志留存时长，单位：天。可选值：<ul><li>31 ；</li><li>183 ；</li><li>365 。</li></ul><strong>注意</strong>：修改日志存储时长后，已有日志与新增日志将统一按照修改后存储时长淘汰，预计 24 小时左右生效。<strong>上一次修改生效前不可再次修改，请谨慎修改</strong>。</p>
 * @method void setRetentionDays(integer $RetentionDays) 设置<p>日志库内日志留存时长，单位：天。可选值：<ul><li>31 ；</li><li>183 ；</li><li>365 。</li></ul><strong>注意</strong>：修改日志存储时长后，已有日志与新增日志将统一按照修改后存储时长淘汰，预计 24 小时左右生效。<strong>上一次修改生效前不可再次修改，请谨慎修改</strong>。</p>
 */
class ModifyLogStoreRequest extends AbstractModel
{
    /**
     * @var string <p>待修改的日志库所属站点 ID。</p>
     */
    public $ZoneId;

    /**
     * @var string <p>待修改的日志库 ID 。</p>
     */
    public $LogStoreId;

    /**
     * @var integer <p>日志库内日志留存时长，单位：天。可选值：<ul><li>31 ；</li><li>183 ；</li><li>365 。</li></ul><strong>注意</strong>：修改日志存储时长后，已有日志与新增日志将统一按照修改后存储时长淘汰，预计 24 小时左右生效。<strong>上一次修改生效前不可再次修改，请谨慎修改</strong>。</p>
     */
    public $RetentionDays;

    /**
     * @param string $ZoneId <p>待修改的日志库所属站点 ID。</p>
     * @param string $LogStoreId <p>待修改的日志库 ID 。</p>
     * @param integer $RetentionDays <p>日志库内日志留存时长，单位：天。可选值：<ul><li>31 ；</li><li>183 ；</li><li>365 。</li></ul><strong>注意</strong>：修改日志存储时长后，已有日志与新增日志将统一按照修改后存储时长淘汰，预计 24 小时左右生效。<strong>上一次修改生效前不可再次修改，请谨慎修改</strong>。</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("LogStoreId",$param) and $param["LogStoreId"] !== null) {
            $this->LogStoreId = $param["LogStoreId"];
        }

        if (array_key_exists("RetentionDays",$param) and $param["RetentionDays"] !== null) {
            $this->RetentionDays = $param["RetentionDays"];
        }
    }
}
