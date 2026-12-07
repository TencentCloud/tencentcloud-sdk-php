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
 * 爆款复刻输出配置信息。
 *
 * @method string getStorageMode() 获取<p>存储模式。</p><p>枚举值：</p><ul><li>Temporary： 临时存储，生成的视频文件不会存储到云点播，可在事件通知中获取到临时访问的 URL，有效期 7 天。</li><li>Permanent： 永久存储，生成的视频文件将存储到云点播，可在事件通知中获取到 FileId。</li></ul><p>默认值：Temporary</p>
 * @method void setStorageMode(string $StorageMode) 设置<p>存储模式。</p><p>枚举值：</p><ul><li>Temporary： 临时存储，生成的视频文件不会存储到云点播，可在事件通知中获取到临时访问的 URL，有效期 7 天。</li><li>Permanent： 永久存储，生成的视频文件将存储到云点播，可在事件通知中获取到 FileId。</li></ul><p>默认值：Temporary</p>
 * @method string getMediaName() 获取<p>输出媒体文件名，最长 64 个字符。缺省由系统指定生成文件名。</p>
 * @method void setMediaName(string $MediaName) 设置<p>输出媒体文件名，最长 64 个字符。缺省由系统指定生成文件名。</p>
 * @method integer getClassId() 获取<p>分类ID，用于对媒体进行分类管理，可通过 <a href="/document/product/266/7812">创建分类</a> 接口，创建分类，获得分类 ID。<li>默认值：0，表示其他分类。</li></p>
 * @method void setClassId(integer $ClassId) 设置<p>分类ID，用于对媒体进行分类管理，可通过 <a href="/document/product/266/7812">创建分类</a> 接口，创建分类，获得分类 ID。<li>默认值：0，表示其他分类。</li></p>
 * @method string getExpireTime() 获取<p>输出文件的过期时间，超过该时间文件将被删除，默认为永久不过期，格式按照 ISO 8601标准表示，详见 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式说明</a>。</p>
 * @method void setExpireTime(string $ExpireTime) 设置<p>输出文件的过期时间，超过该时间文件将被删除，默认为永久不过期，格式按照 ISO 8601标准表示，详见 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式说明</a>。</p>
 * @method float getDuration() 获取<p>输出时长，必须为整数；0 表示跟随参考视频。</p><p>单位：秒。</p><p>未传或为 0 时跟随参考视频，非零时 flash 支持 4 至 15 秒、script+pro 支持 4 至 30 秒、motion+pro 支持 4 至 120 秒，且不能超过参考视频时长，负数、小数和超出当前模式档位范围的值均会报参数错误。</p>
 * @method void setDuration(float $Duration) 设置<p>输出时长，必须为整数；0 表示跟随参考视频。</p><p>单位：秒。</p><p>未传或为 0 时跟随参考视频，非零时 flash 支持 4 至 15 秒、script+pro 支持 4 至 30 秒、motion+pro 支持 4 至 120 秒，且不能超过参考视频时长，负数、小数和超出当前模式档位范围的值均会报参数错误。</p>
 * @method string getResolution() 获取<p>分辨率。 </p><p>入参限制：支持 720P、1080P</p>
 * @method void setResolution(string $Resolution) 设置<p>分辨率。 </p><p>入参限制：支持 720P、1080P</p>
 * @method string getAspectRatio() 获取<p>宽高比。</p><p>入参限制：16:9、4:3、1:1、3:4、9:16、21:9、adaptive。adaptive 仅 pro 支持。为空时按参考视频方向选择。</p>
 * @method void setAspectRatio(string $AspectRatio) 设置<p>宽高比。</p><p>入参限制：16:9、4:3、1:1、3:4、9:16、21:9、adaptive。adaptive 仅 pro 支持。为空时按参考视频方向选择。</p>
 * @method string getModelTier() 获取<p>模式。</p><p>枚举值：</p><ul><li>pro： 专业版</li><li>flash： 高级版</li></ul><p>默认值：flash</p>
 * @method void setModelTier(string $ModelTier) 设置<p>模式。</p><p>枚举值：</p><ul><li>pro： 专业版</li><li>flash： 高级版</li></ul><p>默认值：flash</p>
 */
class CloneViralOutputConfig extends AbstractModel
{
    /**
     * @var string <p>存储模式。</p><p>枚举值：</p><ul><li>Temporary： 临时存储，生成的视频文件不会存储到云点播，可在事件通知中获取到临时访问的 URL，有效期 7 天。</li><li>Permanent： 永久存储，生成的视频文件将存储到云点播，可在事件通知中获取到 FileId。</li></ul><p>默认值：Temporary</p>
     */
    public $StorageMode;

    /**
     * @var string <p>输出媒体文件名，最长 64 个字符。缺省由系统指定生成文件名。</p>
     */
    public $MediaName;

    /**
     * @var integer <p>分类ID，用于对媒体进行分类管理，可通过 <a href="/document/product/266/7812">创建分类</a> 接口，创建分类，获得分类 ID。<li>默认值：0，表示其他分类。</li></p>
     */
    public $ClassId;

    /**
     * @var string <p>输出文件的过期时间，超过该时间文件将被删除，默认为永久不过期，格式按照 ISO 8601标准表示，详见 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式说明</a>。</p>
     */
    public $ExpireTime;

    /**
     * @var float <p>输出时长，必须为整数；0 表示跟随参考视频。</p><p>单位：秒。</p><p>未传或为 0 时跟随参考视频，非零时 flash 支持 4 至 15 秒、script+pro 支持 4 至 30 秒、motion+pro 支持 4 至 120 秒，且不能超过参考视频时长，负数、小数和超出当前模式档位范围的值均会报参数错误。</p>
     */
    public $Duration;

    /**
     * @var string <p>分辨率。 </p><p>入参限制：支持 720P、1080P</p>
     */
    public $Resolution;

    /**
     * @var string <p>宽高比。</p><p>入参限制：16:9、4:3、1:1、3:4、9:16、21:9、adaptive。adaptive 仅 pro 支持。为空时按参考视频方向选择。</p>
     */
    public $AspectRatio;

    /**
     * @var string <p>模式。</p><p>枚举值：</p><ul><li>pro： 专业版</li><li>flash： 高级版</li></ul><p>默认值：flash</p>
     */
    public $ModelTier;

    /**
     * @param string $StorageMode <p>存储模式。</p><p>枚举值：</p><ul><li>Temporary： 临时存储，生成的视频文件不会存储到云点播，可在事件通知中获取到临时访问的 URL，有效期 7 天。</li><li>Permanent： 永久存储，生成的视频文件将存储到云点播，可在事件通知中获取到 FileId。</li></ul><p>默认值：Temporary</p>
     * @param string $MediaName <p>输出媒体文件名，最长 64 个字符。缺省由系统指定生成文件名。</p>
     * @param integer $ClassId <p>分类ID，用于对媒体进行分类管理，可通过 <a href="/document/product/266/7812">创建分类</a> 接口，创建分类，获得分类 ID。<li>默认值：0，表示其他分类。</li></p>
     * @param string $ExpireTime <p>输出文件的过期时间，超过该时间文件将被删除，默认为永久不过期，格式按照 ISO 8601标准表示，详见 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式说明</a>。</p>
     * @param float $Duration <p>输出时长，必须为整数；0 表示跟随参考视频。</p><p>单位：秒。</p><p>未传或为 0 时跟随参考视频，非零时 flash 支持 4 至 15 秒、script+pro 支持 4 至 30 秒、motion+pro 支持 4 至 120 秒，且不能超过参考视频时长，负数、小数和超出当前模式档位范围的值均会报参数错误。</p>
     * @param string $Resolution <p>分辨率。 </p><p>入参限制：支持 720P、1080P</p>
     * @param string $AspectRatio <p>宽高比。</p><p>入参限制：16:9、4:3、1:1、3:4、9:16、21:9、adaptive。adaptive 仅 pro 支持。为空时按参考视频方向选择。</p>
     * @param string $ModelTier <p>模式。</p><p>枚举值：</p><ul><li>pro： 专业版</li><li>flash： 高级版</li></ul><p>默认值：flash</p>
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
        if (array_key_exists("StorageMode",$param) and $param["StorageMode"] !== null) {
            $this->StorageMode = $param["StorageMode"];
        }

        if (array_key_exists("MediaName",$param) and $param["MediaName"] !== null) {
            $this->MediaName = $param["MediaName"];
        }

        if (array_key_exists("ClassId",$param) and $param["ClassId"] !== null) {
            $this->ClassId = $param["ClassId"];
        }

        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }

        if (array_key_exists("Duration",$param) and $param["Duration"] !== null) {
            $this->Duration = $param["Duration"];
        }

        if (array_key_exists("Resolution",$param) and $param["Resolution"] !== null) {
            $this->Resolution = $param["Resolution"];
        }

        if (array_key_exists("AspectRatio",$param) and $param["AspectRatio"] !== null) {
            $this->AspectRatio = $param["AspectRatio"];
        }

        if (array_key_exists("ModelTier",$param) and $param["ModelTier"] !== null) {
            $this->ModelTier = $param["ModelTier"];
        }
    }
}
