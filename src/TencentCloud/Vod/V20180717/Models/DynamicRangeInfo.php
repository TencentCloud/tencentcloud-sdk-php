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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 画面动态范围信息。
 *
 * @method string getType() 获取<p>画面动态范围信息。</p><p>枚举值：</p><ul><li>SDR： Standard Dynamic Range 标准动态范围</li><li>HDR： High Dynamic Range 高动态范围</li><li>Unknown： 无法判定视频的动态范围，例如未探测到可识别的 HDR/SDR 属性或探测失败</li></ul>
 * @method void setType(string $Type) 设置<p>画面动态范围信息。</p><p>枚举值：</p><ul><li>SDR： Standard Dynamic Range 标准动态范围</li><li>HDR： High Dynamic Range 高动态范围</li><li>Unknown： 无法判定视频的动态范围，例如未探测到可识别的 HDR/SDR 属性或探测失败</li></ul>
 * @method string getHDRType() 获取<p>高动态范围类型，当 Type 为 HDR 时有效。目前支持的可取值：</p><li>hdr10：表示 hdr10 标准；</li><li>hlg：表示 hlg 标准。</li>
 * @method void setHDRType(string $HDRType) 设置<p>高动态范围类型，当 Type 为 HDR 时有效。目前支持的可取值：</p><li>hdr10：表示 hdr10 标准；</li><li>hlg：表示 hlg 标准。</li>
 */
class DynamicRangeInfo extends AbstractModel
{
    /**
     * @var string <p>画面动态范围信息。</p><p>枚举值：</p><ul><li>SDR： Standard Dynamic Range 标准动态范围</li><li>HDR： High Dynamic Range 高动态范围</li><li>Unknown： 无法判定视频的动态范围，例如未探测到可识别的 HDR/SDR 属性或探测失败</li></ul>
     */
    public $Type;

    /**
     * @var string <p>高动态范围类型，当 Type 为 HDR 时有效。目前支持的可取值：</p><li>hdr10：表示 hdr10 标准；</li><li>hlg：表示 hlg 标准。</li>
     */
    public $HDRType;

    /**
     * @param string $Type <p>画面动态范围信息。</p><p>枚举值：</p><ul><li>SDR： Standard Dynamic Range 标准动态范围</li><li>HDR： High Dynamic Range 高动态范围</li><li>Unknown： 无法判定视频的动态范围，例如未探测到可识别的 HDR/SDR 属性或探测失败</li></ul>
     * @param string $HDRType <p>高动态范围类型，当 Type 为 HDR 时有效。目前支持的可取值：</p><li>hdr10：表示 hdr10 标准；</li><li>hlg：表示 hlg 标准。</li>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("HDRType",$param) and $param["HDRType"] !== null) {
            $this->HDRType = $param["HDRType"];
        }
    }
}
